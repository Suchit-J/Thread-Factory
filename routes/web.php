<?php

use App\Http\Controllers\Auth\LoginController;
use App\Livewire\CustomerManagement;
use Illuminate\Support\Facades\Route;
use App\Livewire\DepartmentLedger;
use App\Livewire\DispatchHistory;
use App\Livewire\DispatchOrder;
use App\Livewire\FactoryDashboard;
use App\Livewire\OrderManagement;
use App\Livewire\OrderDetails;
use App\Models\Customer;
use App\Models\Ledger;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

// Auth routes (public)
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected app routes
Route::middleware('auth')->group(function () {

    Route::get('/', FactoryDashboard::class)->name('dashboard');
    Route::get('/ledger/{dept}', DepartmentLedger::class)->name('ledger');
    Route::get('/dispatch', DispatchOrder::class)->name('dispatch');
    Route::get('/customers', CustomerManagement::class)->name('customers');
    Route::get('/orders', OrderManagement::class)->name('orders');
    Route::get('/orders/{order}', OrderDetails::class)->name('order-details');
    Route::get('/dispatch/history', DispatchHistory::class)->name('dispatch.history');

    Route::get('/print-dispatch/', function () {
        $token = request('token');

        if (!$token) return 'No token provided.';

        try {
            $decrypted = Crypt::decryptString($token);
            [$date, $time, $customerId] = explode('|', $decrypted);

            $query = Ledger::where('department', 'dispatched')
                ->where('entry_date', $date)
                ->where('entry_time', $time);

            if ($customerId === 'null' || empty($customerId)) {
                $query->whereNull('customer_id');
            } else {
                $query->where('customer_id', $customerId);
            }

            $items = $query->get();

            if ($items->isEmpty()) return 'Order not found.';

            $customerName = 'WALK-IN';
            if ($customerId !== 'null' && !empty($customerId)) {
                $customer = Customer::find($customerId);
                $customerName = $customer ? $customer->name : 'WALK-IN';
            }

            return view('print.packing-list', [
                'items'        => $items,
                'customerName' => $customerName,
                'orderDate'    => $date,
            ]);
        } catch (\Exception) {
            return 'Invalid or expired print token.';
        }
    })->name('print.dispatch');

    // CSV: current stock snapshot (dashboard export)
    Route::get('/export/stock', function () {
        $stocks = Ledger::select('thread_type', 'shade_code')
            ->addSelect([
                DB::raw("SUM(CASE WHEN department = 'raw_storage' THEN qty_in - qty_out ELSE 0 END) as raw_bal"),
                DB::raw("SUM(CASE WHEN department = 'rewind_process' THEN qty_in - qty_out ELSE 0 END) as rewind_bal"),
                DB::raw("SUM(CASE WHEN department = 'damaged_rewind' THEN qty_in - qty_out ELSE 0 END) as dmg_rew_bal"),
                DB::raw("SUM(CASE WHEN department = 'rewind_storage' THEN qty_in - qty_out ELSE 0 END) as rew_stk_bal"),
                DB::raw("SUM(CASE WHEN department = 'dyeing' THEN qty_in - qty_out ELSE 0 END) as dyeing_bal"),
                DB::raw("SUM(CASE WHEN department = 'wet_storage' THEN qty_in - qty_out ELSE 0 END) as wet_stk_bal"),
                DB::raw("SUM(CASE WHEN department = 'faulty_dyed' THEN qty_in - qty_out ELSE 0 END) as faulty_bal"),
                DB::raw("SUM(CASE WHEN department = 'fd_rewind_process' THEN qty_in - qty_out ELSE 0 END) as fd_rew_bal"),
                DB::raw("SUM(CASE WHEN department = 'fd_rewind_storage' THEN qty_in - qty_out ELSE 0 END) as fd_rew_stk_bal"),
                DB::raw("SUM(CASE WHEN department = 'oven' THEN qty_in - qty_out ELSE 0 END) as oven_bal"),
                DB::raw("SUM(CASE WHEN department = 'coning' THEN qty_in - qty_out ELSE 0 END) as coning_bal"),
                DB::raw("SUM(CASE WHEN department = 'packaging' THEN qty_in - qty_out ELSE 0 END) as pkg_bal"),
                DB::raw("SUM(CASE WHEN department NOT IN ('packaging','dispatched') THEN qty_in - qty_out ELSE 0 END) as total_wip"),
                DB::raw("SUM(CASE WHEN department = 'packaging' THEN qty_in - qty_out ELSE 0 END) as total_fg"),
            ])
            ->groupBy('thread_type', 'shade_code')
            ->get();

        $headers = ['Thread Type', 'Shade', 'Raw', 'Rewind', 'Dmg Rewind', 'Rewind Stk', 'Dyeing', 'Wet Stk', 'Faulty', 'FD Rewind', 'FD Stk', 'Oven', 'Coning (Rolls)', 'Packaging (Cones)', 'Total WIP', 'Total FG'];

        $filename = 'stock-snapshot-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($stocks, $headers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($stocks as $s) {
                fputcsv($out, [
                    $s->thread_type, $s->shade_code,
                    $s->raw_bal, $s->rewind_bal, $s->dmg_rew_bal, $s->rew_stk_bal,
                    $s->dyeing_bal, $s->wet_stk_bal, $s->faulty_bal,
                    $s->fd_rew_bal, $s->fd_rew_stk_bal, $s->oven_bal,
                    $s->coning_bal, $s->pkg_bal,
                    $s->total_wip, $s->total_fg,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    })->name('export.stock');

    // CSV: dispatch history
    Route::get('/export/dispatch-history', function () {
        $records = Ledger::with('customer')
            ->where('department', 'dispatched')
            ->orderByDesc('entry_date')
            ->orderByDesc('entry_time')
            ->get();

        $filename = 'dispatch-history-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Time', 'Customer', 'Thread Type', 'Shade', 'Qty (cones)']);
            foreach ($records as $r) {
                fputcsv($out, [
                    $r->entry_date,
                    $r->entry_time,
                    $r->customer?->name ?? 'WALK-IN',
                    $r->thread_type,
                    $r->shade_code,
                    $r->qty_in > 0 ? $r->qty_in : $r->qty_out,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    })->name('export.dispatch');

});

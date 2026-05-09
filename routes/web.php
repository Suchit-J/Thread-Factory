<?php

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
use Illuminate\Support\Facades\Log;

Route::get('/', FactoryDashboard::class); // Make it your home page!
Route::get('/ledger/{dept}', DepartmentLedger::class)->name('ledger');

// NEW: Dispatch & Customers
Route::get('/dispatch', DispatchOrder::class)->name('dispatch');
Route::get('/customers', CustomerManagement::class)->name('customers');
Route::get('/orders', OrderManagement::class)->name('orders');
Route::get('/orders/{order}', OrderDetails::class)->name('order-details');

route::get('/dispatch/history', DispatchHistory::class)->name('dispatch.history');

Route::get('/print-dispatch/', function () {
    // Get the token from the request query (?token=...)
    $token = request('token');

    if (!$token) return "No token provided.";
    try {
        $decrypted = Crypt::decryptString($token);
        [$date, $time, $customerId] = explode('|', $decrypted);

        $query = Ledger::where('department', 'dispatched')
            ->where('entry_date', $date)
            ->where('entry_time', $time);

        // THE FIX: Check if the decrypted ID is the string 'null' or empty
        if ($customerId === 'null' || empty($customerId)) {
            $query->whereNull('customer_id');
        } else {
            $query->where('customer_id', $customerId);
        }

        $items = $query->get();

        if ($items->isEmpty()) return "Order not found.";

        // Fetch customer name, defaulting to WALK-IN if ID is null
        $customerName = 'WALK-IN';
        if ($customerId !== 'null' && !empty($customerId)) {
            $customer = Customer::find($customerId);
            $customerName = $customer ? $customer->name : 'WALK-IN';
        }

        return view('print.packing-list', [
            'items' => $items,
            'customerName' => $customerName,
            'orderDate' => $date
        ]);
    } catch (\Exception $e) {
        // return abort(404);
        return "Invalid or expired print token.";
    }
})->name('print.dispatch');

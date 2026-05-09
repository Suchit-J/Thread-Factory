<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Poll;
use App\Models\Ledger;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

#[Poll(5000)]
class FactoryDashboard extends Component
{
    public $filterDate;
    public $viewMode = 'all';
    public $selectedThreadType = 'all';
    public $search = '';

    public function mount()
    {
        $this->filterDate = now()->format('Y-m-d');
    }

    public function render()
    {
        $kpis = [
            'total_cones'     => (int) Ledger::where('department', 'packaging')->sum(DB::raw('qty_in - qty_out')),
            'pending_orders'  => Order::where('status', 'pending')->count(),
            'dispatched_today' => (int) Ledger::where('department', 'dispatched')
                ->where('entry_date', now()->toDateString())
                ->sum('qty_in'),
            'faulty_this_week' => (int) Ledger::whereIn('department', ['damaged_rewind', 'faulty_dyed'])
                ->whereBetween('entry_date', [now()->startOfWeek()->toDateString(), now()->toDateString()])
                ->sum('qty_in'),
        ];
        $stocks = Ledger::select('thread_type', 'shade_code')
            ->when(
                $this->viewMode === 'daily',
                function ($query) {
                    return $query->addSelect([
                        DB::raw("SUM(CASE WHEN department = 'raw_storage' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as raw_bal"),
                        DB::raw("SUM(CASE WHEN department = 'rewind_process' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as rewind_bal"),
                        DB::raw("SUM(CASE WHEN department = 'damaged_rewind' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as dmg_rew_bal"),
                        DB::raw("SUM(CASE WHEN department = 'rewind_storage' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as rew_stk_bal"),
                        // Group 2: Processing
                        DB::raw("SUM(CASE WHEN department = 'dyeing' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as dyeing_bal"),
                        DB::raw("SUM(CASE WHEN department = 'wet_storage' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as wet_stk_bal"),
                        DB::raw("SUM(CASE WHEN department = 'faulty_dyed' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as faulty_bal"),
                        DB::raw("SUM(CASE WHEN department = 'fd_rewind_process' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as fd_rew_bal"),
                        DB::raw("SUM(CASE WHEN department = 'fd_rewind_storage' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as fd_rew_stk_bal"),
                        DB::raw("SUM(CASE WHEN department = 'oven' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as oven_bal"),
                        // Group 3: Finish
                        DB::raw("SUM(CASE WHEN department = 'coning' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as coning_bal"),
                        DB::raw("SUM(CASE WHEN department = 'packaging' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as pkg_bal"),
                        // NEW TOTAL LOGIC
                        DB::raw("SUM(CASE WHEN department NOT IN ('packaging', 'dispatched') AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as total_wip_rolls"),
                        DB::raw("SUM(CASE WHEN department = 'packaging' AND entry_date = ? THEN qty_in - qty_out ELSE 0 END) as total_finished_cones")
                    ])->setBindings(
                        array_fill(0, 14, $this->filterDate),
                        'select'
                    );
                },
                function ($query) {
                    return $query->addSelect([
                        DB::raw("SUM(CASE WHEN department = 'raw_storage' THEN qty_in - qty_out ELSE 0 END) as raw_bal"),
                        DB::raw("SUM(CASE WHEN department = 'rewind_process' THEN qty_in - qty_out ELSE 0 END) as rewind_bal"),
                        DB::raw("SUM(CASE WHEN department = 'damaged_rewind' THEN qty_in - qty_out ELSE 0 END) as dmg_rew_bal"),
                        DB::raw("SUM(CASE WHEN department = 'rewind_storage' THEN qty_in - qty_out ELSE 0 END) as rew_stk_bal"),
                        // Group 2: Processing
                        DB::raw("SUM(CASE WHEN department = 'dyeing' THEN qty_in - qty_out ELSE 0 END) as dyeing_bal"),
                        DB::raw("SUM(CASE WHEN department = 'wet_storage' THEN qty_in - qty_out ELSE 0 END) as wet_stk_bal"),
                        DB::raw("SUM(CASE WHEN department = 'faulty_dyed' THEN qty_in - qty_out ELSE 0 END) as faulty_bal"),
                        DB::raw("SUM(CASE WHEN department = 'fd_rewind_process' THEN qty_in - qty_out ELSE 0 END) as fd_rew_bal"),
                        DB::raw("SUM(CASE WHEN department = 'fd_rewind_storage' THEN qty_in - qty_out ELSE 0 END) as fd_rew_stk_bal"),
                        DB::raw("SUM(CASE WHEN department = 'oven' THEN qty_in - qty_out ELSE 0 END) as oven_bal"),
                        // Group 3: Finish
                        DB::raw("SUM(CASE WHEN department = 'coning' THEN qty_in - qty_out ELSE 0 END) as coning_bal"),
                        DB::raw("SUM(CASE WHEN department = 'packaging' THEN qty_in - qty_out ELSE 0 END) as pkg_bal"),
                        // NEW TOTAL LOGIC
                        DB::raw("SUM(CASE WHEN department NOT IN ('packaging', 'dispatched') THEN qty_in - qty_out ELSE 0 END) as total_wip_rolls"),
                        DB::raw("SUM(CASE WHEN department = 'packaging' THEN qty_in - qty_out ELSE 0 END) as total_finished_cones")
                    ]);
                },
            )
            ->when($this->selectedThreadType !== 'all', function ($query) {
                return $query->where('thread_type', $this->selectedThreadType);
            })
            // Add the shade search logic
            ->when($this->search, function ($query) {
                $query->where('shade_code', 'like', '%' . $this->search . '%');
            })
            ->groupBy('thread_type', 'shade_code')
            ->get();

        return view('livewire.factory-dashboard', [
            'stocks' => $stocks,
            'kpis'   => $kpis,
            'logs'   => \App\Models\AuditLog::latest()->take(5)->get(),
        ]);
    }
}

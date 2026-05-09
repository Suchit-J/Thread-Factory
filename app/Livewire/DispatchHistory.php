<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Ledger;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class DispatchHistory extends Component
{
    use WithPagination;

    public $searchTerm = '';

    // Reset pagination when searching to avoid "No results found" on page 2
    public function updatingSearchTerm()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Group entries by Customer and Timestamp to identify unique orders
        // $orders = Ledger::where('department', 'dispatched')
        //     ->when($this->searchTerm, function ($q) {
        //         $q->whereHas('customer', function ($query) {
        //             $query->where('name', 'like', '%' . $this->searchTerm . '%');
        //         });
        //     })
        //     ->select(
        //         'customer_id',
        //         'entry_date',
        //         'entry_time',
        //         'thread_type',
        //         DB::raw('SUM(qty_out) as total_units'),
        //         DB::raw('COUNT(*) as shade_count')
        //     )
        //     ->with('customer')
        //     ->groupBy('customer_id', 'entry_date', 'entry_time', 'thread_type')
        //     ->orderBy('entry_date', 'desc')
        //     ->orderBy('entry_time', 'desc')
        //     ->paginate(15);

        // return view('livewire.dispatch-history', ['orders' => $orders]);
        $history = Order::where('status', 'completed')
            ->with(['items', 'customer'])
            ->latest()
            ->paginate(10);

        return view('livewire.dispatch-history', [
            'history' => $history
        ]);
    }
}

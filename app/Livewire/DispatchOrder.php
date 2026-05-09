<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Ledger;
use App\Models\Shade;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class DispatchOrder extends Component
{
    public $thread_type = '2/60';
    public $search = '';
    public $selected_customer;
    public $dispatch_date;

    // This holds the items being prepared for this order
    public $items = [];

    public function mount()
    {
        $this->dispatch_date = now()->format('Y-m-d');
    }

    public function addItem($shadeCode, $boxes, $cones)
    {
        // BUG FIX 4: Validate inputs are positive numbers
        if ($boxes < 0 || $cones < 0 || ($boxes == 0 && $cones == 0)) {
            session()->flash('error', "Please enter a valid quantity.");
            return;
        }

        $multiplier = ($this->thread_type == '2/60') ? 15 : 10;
        $total_qty = ($boxes * $multiplier) + $cones;

        // 1. Calculate current balance specifically in 'packaging'
        $currentStock = Ledger::where('department', 'packaging')
            ->where('thread_type', $this->thread_type)
            ->where('shade_code', $shadeCode)
            ->selectRaw('SUM(qty_in - qty_out) as balance')
            ->value('balance') ?? 0;

        // 2. Check if we have enough
        if ($total_qty > $currentStock) {
            session()->flash('error', "Shortage! Only {$currentStock} units available for Shade {$shadeCode}.");
            return;
        }

        // 3. Add the item
        if ($total_qty > 0) {
            // BUG FIX 2: Capture thread_type per item to prevent mid-order switch errors
            $this->items[] = [
                'shade' => $shadeCode,
                'thread_type' => $this->thread_type,
                'boxes' => $boxes,
                'cones' => $cones,
                'total_qty' => $total_qty
            ];
        }
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function submitOrder()
    {
        // BUG FIX 5: Use a fixed timestamp for the entire order group
        $fixedTime = now()->format('H:i');

        // 1. Validation Guard
        $this->validate([
            'selected_customer' => 'required',
            'items' => 'required|min:1',
            'dispatch_date' => 'required|date|before_or_equal:today' // BUG FIX: No time travel
        ], [
            'selected_customer.required' => 'Please select a Dealer before completing the dispatch.'
        ]);

        // 2. Create the ledger entries
        // foreach($this->items as $item) {
        //     Ledger::create([
        //         'entry_date' => $this->dispatch_date,
        //         'entry_time' => now()->format('H:i'),
        //         'department' => 'dispatched',
        //         'thread_type' => $this->thread_type,
        //         'shade_code' => $item['shade'],
        //         'qty_out' => $item['total_qty'],
        //         'customer_id' => $this->selected_customer,
        //         'additional_info' => "Boxes: {$item['boxes']}, Cones: {$item['cones']}"
        //     ]);
        // }
        DB::transaction(function () use ($fixedTime) {
            // 2. Process each item
            foreach ($this->items as $item) {
                // RE-CHECK STOCK (The Race Condition Guard)
                $currentStock = Ledger::where('department', 'packaging')
                    ->where('thread_type', $item['thread_type'])
                    ->where('shade_code', $item['shade'])
                    ->selectRaw('SUM(qty_in - qty_out) as balance')
                    ->lockForUpdate() // Locks the rows so no other process can take them
                    ->value('balance') ?? 0;

                if ($item['total_qty'] > $currentStock) {
                    throw new \Exception("Stock for {$item['shade']} changed during processing. Please try again.");
                }

                $commonData = [
                    'entry_date'  => $this->dispatch_date,
                    'entry_time'  => $fixedTime,
                    'thread_type' => $item['thread_type'],
                    'shade_code'  => $item['shade'],
                    'qty_out'     => $item['total_qty'], // This is the amount leaving stock
                ];

                // ACTION A: Remove from Packaging Stock
                Ledger::create(array_merge($commonData, [
                    'department' => 'packaging',
                    'additional_info' => "Sent to Dispatch for Dealer ID: {$this->selected_customer}"
                ]));

                // ACTION B: Record in Dispatch Ledger for History & PDF
                Ledger::create(array_merge($commonData, [
                    'department'      => 'dispatched',
                    'customer_id'     => $this->selected_customer,
                    'additional_info' => json_encode(['boxes' => (int) $item['boxes'], 'cones' => (int) $item['cones']]),
                ]));
            }
        });
        return redirect()->to('/')->with('success', 'Order Dispatched Successfully!');
    }

    public function resetOrder() // BUG FIX 6: Clear Order Button
    {
        $this->reset(['items', 'selected_customer']);
        session()->flash('success', 'Order cleared.');
    }

    // public function render()
    // {
    //     return view('livewire.dispatch-order', [
    //         'shades' => Shade::where('code', 'like', '%' . $this->search . '%')->take(10)->get(),
    //         'customers' => Customer::all()
    //     ]);
    // }
    public function render()
    {
        $search = $this->search;

        $query = Shade::query();

        if ($search !== null && $search !== '') {
            $query->where('code', 'like', '%' . $search . '%')
                ->orderByRaw("
                  CASE
                      WHEN code = ? THEN 1
                      WHEN code LIKE ? THEN 2
                      ELSE 3
                  END
              ", [$search, $search . '%']);
        }

        return view('livewire.dispatch-order', [
            'shades' => $query->take(10)->get(),
            'customers' => Customer::all()
        ]);
    }
}

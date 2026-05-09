<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ledger;
use App\Models\Shade;
use Illuminate\Support\Facades\DB;

class OrderManagement extends Component
{
    public $order_number, $customer_id, $items = [];

    // For the "Add Order" Modal
    public $new_thread_type = '2/60';
    public $new_shade_code = '';
    public $new_qty_cones = 0;
    // public $shade_code;

    protected $listeners = ['refreshOrders' => '$refresh'];

    public $availableShades = [];

    public function mount()
    {
        $this->items = [];
        $this->availableShades = Shade::pluck('code')->toArray();
    }

    public function addItem()
    {
        $this->validate([
            'new_shade_code' => 'required',
            'new_qty_cones' => 'required|numeric|min:1'
        ]);

        $this->items[] = [
            'thread_type' => $this->new_thread_type,
            'shade_code' => $this->new_shade_code,
            'qty_cones' => $this->new_qty_cones
        ];

        $this->reset(['new_shade_code', 'new_qty_cones']);
    }

    public function addNewShade()
    {
        if (!empty($this->new_shade_code)) {
            $this->new_shade_code = strtoupper($this->new_shade_code);
            $status = Shade::firstOrCreate(['code' => $this->new_shade_code]);
            if ($status->wasRecentlyCreated) {
                session()->flash('success', 'New shade added to master list.');
            } else {
                session()->flash('info', 'Shade already exists in master list.');
            }
        }
    }

    public function completeOrder($id)
    {
        DB::transaction(function () use ($id) {
            $order = Order::findOrFail($id);

            // 1. Mark the order as completed
            $order->update(['status' => 'completed']);

            // 2. Optional: If you want to automatically deduct from Ledger
            // when an order is completed, we would add Ledger::create logic here.
            // For now, we focus on the History tracking.
        });
        session()->flash('success', "Order marked as completed and moved to History.");
    }

    public function deleteOrder($id)
    {
        $order = Order::find($id);
        if ($order) {
            // order_items will be deleted automatically if you set up cascade on migration
            $order->delete();
            session()->flash('error', "Order deleted successfully.");
        }
    }

    public function saveOrder()
    {
        $this->validate(['items' => 'required|array|min:1']);

        DB::transaction(function () {
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'customer_id' => $this->customer_id,
                'status' => 'pending'
            ]);

            foreach ($this->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'thread_type' => $item['thread_type'],
                    'shade_code' => $item['shade_code'],
                    'qty_cones' => $item['qty_cones']
                ]);
            }
        });

        $this->reset(['items', 'customer_id']);
        session()->flash('success', 'Order Placed Successfully.');
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items); // Re-index the array
    }

    public function getRequirementsProperty()
    {
        // 1. Total Cones Ordered (Demand)
        $demand = OrderItem::whereHas('order', fn($q) => $q->where('status', 'pending'))
            ->select('thread_type', 'shade_code', DB::raw('SUM(qty_cones) as total_ordered'))
            ->groupBy('thread_type', 'shade_code')
            ->get();

        return $demand->map(function ($req) {
            // 2. Ready Stock (Packaging Dept)
            $req->ready = Ledger::where('department', 'packaging')
                ->where('thread_type', $req->thread_type)
                ->where('shade_code', $req->shade_code)
                ->sum(DB::raw('qty_in - qty_out'));

            // 3. WIP (Everything else converted to Cones)
            $wipRolls = Ledger::whereNotIn('department', ['packaging', 'dispatched'])
                ->where('thread_type', $req->thread_type)
                ->where('shade_code', $req->shade_code)
                ->sum(DB::raw('qty_in - qty_out'));

            $multiplier = ($req->thread_type == '2/60') ? 15 : 142.5;
            $req->wip = $wipRolls * $multiplier;

            // 4. The Gap: Ordered - (Ready + WIP)
            $req->shortfall = max(0, $req->total_ordered - ($req->ready + $req->wip));

            return $req;
        });
    }

    public function render()
    {
        return view('livewire.order-management', [
            'requirements' => $this->requirements,
            'customers' => \App\Models\Customer::all()
        ]);
    }
}

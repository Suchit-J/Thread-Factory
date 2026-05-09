<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;

class OrderDetails extends Component
{
    public $order;

    public function mount(Order $order)
    {
        // Load the order with items and customer info
        $this->order = $order->load(['items', 'customer']);
    }

    public function render()
    {
        return view('livewire.order-details');
    }
}

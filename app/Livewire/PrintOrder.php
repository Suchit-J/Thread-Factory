<?php

use App\Models\Customer;
use App\Models\Ledger;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;

class PrintOrder extends Component
{
    public function printDispatch($token)
    {
        $decrypted = Crypt::decryptString($token);
        [$date, $time, $customerId] = explode('|', $decrypted);

        $items = Ledger::where('department', 'dispatched')
            ->where('entry_date', $date)
            ->where('entry_time', $time)
            ->where('customer_id', $customerId)
            ->get();

        $customer = Customer::find($customerId);

        return view('print.packing-list', [
            'items' => $items,
            'customerName' => $customer->name ?? 'WALK-IN',
            'orderDate' => $date
        ]);
    }
}

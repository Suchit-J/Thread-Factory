<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Customer;
use App\Models\Ledger;

class CustomerManagement extends Component
{
    public $name, $city, $search;

    public function addCustomer()
    {
        // Fix 2: Standardize to uppercase BEFORE validation
        $this->name = strtoupper(trim($this->name));
        $this->city = strtoupper(trim($this->city));

        $this->validate([
            'name' => 'required|min:3|unique:customers,name',
            'city' => 'required|min:2' // Professional PDF needs a city!
        ]);

        // $this->validate(['name' => 'required|unique:customers,name']);
        Customer::create(['name' => $this->name, 'city' => $this->city]);
        $this->reset(['name', 'city']);
        session()->flash('success', 'New Dealer Registered!');
    }

    public function deleteCustomer($id)
    {
        // Fix 1: The Safety Guard
        $hasHistory = Ledger::where('customer_id', $id)->exists();

        if ($hasHistory) {
            session()->flash('error', "Cannot delete! This dealer has active dispatch records in history.");
            return;
        }
        Customer::find($id)->delete();
        session()->flash('success', 'Dealer removed.');
    }

    public function render()
    {
        return view('livewire.customer-management', [
            'customers' => Customer::where('name', 'like', "%{$this->search}%")->get()
        ]);
    }
}

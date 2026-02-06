<?php

namespace Tests\Feature;

use App\Livewire\DepartmentLedger;
use App\Livewire\DispatchOrder;
use App\Livewire\FactoryDashboard;
use App\Models\Ledger;
use Livewire\Livewire;
use Tests\TestCase;

class LedgerStockTest extends TestCase
{
    /** @test */
    public function it_prevents_outward_transfer_if_stock_is_insufficient()
    {
        // Setup: Current Dept has 10 units
        Ledger::create([
            'department' => 'dyeing',
            'thread_type' => '2/60',
            'shade_code' => 'BLACK',
            'qty_in' => 10,
            'type' => 'start'
        ]);

        // Action: Try to send 15 units to Oven
        Livewire::test(DepartmentLedger::class, ['dept' => 'dyeing'])
            ->set('thread_type', '2/60')
            ->set('shade_code', 'BLACK')
            ->set('qty', 15)
            ->set('type', 'out')
            ->set('targetDept', 'oven')
            ->call('addEntry')
            ->assertHasNoErrors()
            ->assertSessionHas('error', 'Insufficient stock in DYEING! Balance: 10');

        // Verify: No entry was created in Oven
        $this->assertEquals(0, Ledger::where('department', 'oven')->count());
    }

    /** @test */
    public function it_calculates_roll_to_cone_conversion_correctly()
    {
        Livewire::test(DepartmentLedger::class, ['dept' => 'coning'])
            ->set('thread_type', '2/60')
            ->set('shade_code', 'RED')
            ->set('qty', 2) // 2 Rolls
            ->set('type', 'out')
            ->set('targetDept', 'packaging')
            ->call('addEntry');

        // 2 Rolls * 15 = 30 Cones
        $this->assertDatabaseHas('ledgers', [
            'department' => 'packaging',
            'qty_in' => 30,
        ]);
    }

    /** @test */
    public function dashboard_separates_rolls_from_cones_in_totals()
    {
        // 1. Create 10 Rolls in Dyeing
        Ledger::create(['department' => 'dyeing', 'qty_in' => 10, 'shade_code' => 'RED', 'thread_type' => '2/60']);

        // 2. Create 100 Cones in Packaging
        Ledger::create(['department' => 'packaging', 'qty_in' => 100, 'shade_code' => 'RED', 'thread_type' => '2/60']);

        Livewire::test(FactoryDashboard::class)
            ->assertViewHas('stocks', function ($stocks) {
                return $stocks->first()->total_wip_rolls == 10.0 &&
                    $stocks->first()->total_finished_cones == 100;
            });
    }

    /** @test */
    public function it_captures_the_correct_multiplier_at_time_of_adding()
    {
        $component = Livewire::test(DispatchOrder::class);

        // 1. Add 1 box of 400m (Should be 15 units)
        $component->set('thread_type', '2/60')
            ->call('addItem', 'SHADE-1', 1, 0);

        // 2. Switch type to 5000m
        $component->set('thread_type', '3/68');

        // 3. Verify the first item is STILL 15 units, not converted to 10
        $items = $component->get('items');
        $this->assertEquals(15, $items[0]['total_qty']);
    }
}

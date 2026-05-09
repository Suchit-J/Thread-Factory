<?php

namespace App\Livewire;

use App\Models\AuditLog;
use Livewire\Component;
use App\Models\Ledger;
use App\Models\Shade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DepartmentLedger extends Component
{
    public $currentDept; // e.g., 'dyeing'
    public $targetDept; // The destiantion for outward entries
    public $entry_date;
    public $entry_time;
    public $showDeleteModal = false;
    public $deletingId = null;
    public $showConversionModal = false;
    public ?float $converted_qty = null;
    public $filterDate;
    public $thread_type,
        $shade_code,
        $qty,
        $type = 'in'; // default to inward
    public $viewMode = 'all';
    // Define the departments that only allow HW or WHITE
    protected $rawDepts = ['raw_storage', 'rewind_process', 'damaged_rewind'];

    // Add these properties to the top of your class
    // public $availableTypes = [];
    // public $availableShades = [];

    public $allShades = [];

    public function mount($dept)
    {
        $this->currentDept = $dept;

        // Default to today so the ledger opens on the current shift
        $this->filterDate = now()->format('Y-m-d');

        $this->entry_date = now()->format('Y-m-d');
        $this->entry_time = now()->format('H:i');
        // Fetch unique types/shades once to start
        // $this->availableTypes = Ledger::distinct()->pluck('thread_type')->toArray();
        // $this->availableShades = Ledger::distinct()->pluck('shade_code')->toArray();

        $this->allShades = \App\Models\Shade::pluck('code')->toArray();
    }

    // 1. Add a helper to check if shade is required
    public function isShadeRequired()
    {
        $noShadeDepts = ['raw_storage', 'rewind_process', 'damaged_rewind'];
        return !in_array($this->currentDept, $noShadeDepts);
    }

    private function isConingToPackagingTransfer(): bool
    {
        return ($this->type == 'out' && $this->currentDept == 'coning' && $this->targetDept == 'packaging') ||
               ($this->type == 'in' && $this->currentDept == 'packaging' && $this->targetDept == 'coning');
    }

    public function addEntry()
    {
        // 1. Dynamic Shade Logic
        if (in_array($this->currentDept, $this->rawDepts)) {
            $this->validate(['shade_code' => 'required|in:HW,WHITE']);
        } else {
            $this->validate(['shade_code' => 'required']);
        }

        // 2. Basic Validation
        $this->validate([
            'entry_date' => 'required|date|before_or_equal:today',
            'entry_time' => 'required',
            'thread_type' => 'required',
            'shade_code' => 'required',
            'type' => 'required|in:in,out,start',
            'qty' => 'required|numeric|min:0.1',
            'targetDept' => 'required_if:type,out,in',
        ]);

        // 3. Balance Check
        if ($this->type == 'out') {
            $balance = Ledger::getBalance($this->currentDept, $this->thread_type, $this->shade_code);
            if ($this->qty > $balance) {
                session()->flash('error', "Insufficient stock in " . strtoupper($this->currentDept) . "! Balance: $balance");
                return;
            }
        }

        if ($this->type == 'in' && $this->targetDept != 'Factory') {
            $balance = Ledger::getBalance($this->targetDept, $this->thread_type, $this->shade_code);
            if ($this->qty > $balance) {
                session()->flash('error', "Source department (" . strtoupper($this->targetDept) . ") does not have enough stock! Available: $balance");
                return;
            }
        }

        // 4. If coning → packaging, ask user for the actual converted cone count
        if ($this->isConingToPackagingTransfer()) {
            $this->showConversionModal = true;
            return;
        }

        $this->performSave();
    }

    public function confirmConversion()
    {
        $this->validate([
            'converted_qty' => 'required|numeric|min:0.1',
        ]);

        $this->showConversionModal = false;
        $this->performSave();
    }

    public function cancelConversion()
    {
        $this->showConversionModal = false;
        $this->converted_qty = null;
    }

    private function performSave()
    {
        DB::transaction(function () {
            $entry = Ledger::create([
                'entry_date' => $this->entry_date,
                'entry_time' => $this->entry_time,
                'department' => $this->currentDept,
                'thread_type' => $this->thread_type,
                'shade_code' => $this->shade_code,
                'qty_in' => ($this->type === 'in' || $this->type == 'start') ? $this->qty : 0,
                'qty_out' => $this->type === 'out' ? $this->qty : 0,
                'is_opening' => $this->type === 'start',
                'additional_info' => $this->type === 'out'
                    ? "Sent to " . strtoupper(str_replace('_', ' ', $this->targetDept))
                    : ($this->type === 'in' ? "From " . strtoupper(str_replace('_', ' ', $this->targetDept)) : ""),
            ]);

            if ($this->isConingToPackagingTransfer()) {
                if ($this->type == 'out') {
                    // CASE A: Coning pushes rolls to Packaging.
                    // User told us how many cones were actually produced.
                    Ledger::create([
                        'entry_date'      => $entry->entry_date,
                        'entry_time'      => $entry->entry_time,
                        'department'      => 'packaging',
                        'thread_type'     => $entry->thread_type,
                        'shade_code'      => $entry->shade_code,
                        'qty_in'          => $this->converted_qty,
                        'parent_id'       => $entry->id,
                        'additional_info' => "Converted from {$entry->qty_out} Rolls ({$this->converted_qty} cones)",
                    ]);
                } else {
                    // CASE B: Packaging pulls rolls from Coning.
                    // Step above created an 'In' in Packaging in Rolls — replace with the user-confirmed cone count.
                    $originalRolls = $entry->qty_in;

                    $entry->update([
                        'qty_in'          => $this->converted_qty,
                        'additional_info' => "Converted from {$originalRolls} Rolls ({$this->converted_qty} cones)",
                    ]);

                    Ledger::create([
                        'entry_date'      => $entry->entry_date,
                        'entry_time'      => $entry->entry_time,
                        'department'      => 'coning',
                        'thread_type'     => $entry->thread_type,
                        'shade_code'      => $entry->shade_code,
                        'qty_out'         => $originalRolls,
                        'parent_id'       => $entry->id,
                        'additional_info' => "Sent to Packaging",
                    ]);
                }
            } elseif ($this->type == 'out' || $this->type == 'in') {
                Ledger::create([
                    'entry_date'      => $entry->entry_date,
                    'entry_time'      => $entry->entry_time,
                    'department'      => $this->targetDept,
                    'thread_type'     => $entry->thread_type,
                    'shade_code'      => $entry->shade_code,
                    'qty_in'          => ($this->type === 'out') ? $entry->qty_out : 0,
                    'qty_out'         => ($this->type === 'in') ? $entry->qty_in : 0,
                    'parent_id'       => $entry->id,
                    'additional_info' => ($this->type === 'out')
                        ? "From " . strtoupper(str_replace('_', ' ', $this->currentDept))
                        : "Sent to " . strtoupper(str_replace('_', ' ', $this->currentDept)),
                ]);
            }
        });

        $this->entry_date = now()->format('Y-m-d');
        $this->entry_time = now()->format('H:i');
        $this->reset(['thread_type', 'shade_code', 'qty', 'targetDept', 'converted_qty']);
        session()->flash('success', 'Entry and Transfer Successful.');
    }

    public function resetForm()
    {
        // Reset inputs but keep current date/time as the "placeholder" values
        $this->reset(['thread_type', 'shade_code', 'qty', 'targetDept', 'type']);
        $this->entry_date = now()->format('Y-m-d');
        $this->entry_time = now()->format('H:i');
        $this->type = 'in'; // Default back to Inward

        session()->flash('success', 'Form cleared.');
    }


    public function confirmDelete($id)
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->deletingId = null;
    }

    // Update your existing deleteEntry method
    public function deleteEntry()
    {
        $this->performDelete($this->deletingId); // Call your existing delete logic
        $this->showDeleteModal = false;
        $this->deletingId = null;
    }

    // public function performDelete($id)
    // {
    //     $entry = Ledger::find($id);

    //     if ($entry) {
    //         // SAFETY CHECK: If this was an 'Outward' entry, check if the child has already sent stock out
    //         if ($entry->qty_out > 0) {
    //             $childEntry = Ledger::where('parent_id', $entry->id)->first();

    //             // If the child entry (in the next dept) has already recorded an 'Outward' move, BLOCK deletion
    //             if ($childEntry && Ledger::where('parent_id', $childEntry->id)->exists()) {
    //                 session()->flash('error', "Cannot delete! This stock has already moved further down the line (e.g. from Rewind to Dyeing). Delete the latest entries first.");
    //                 return;
    //             }

    //             // If safety check passes, delete the child (the Inward at next dept)
    //             if ($childEntry) {
    //                 $childEntry->delete();
    //             }
    //         }

    //         AuditLog::create([
    //             'action' => 'DELETED',
    //             'details' => "{$entry->thread_type} {$entry->shade_code}: in:{$entry->qty_in} out:{$entry->qty_out} units removed from {$entry->department} by user."
    //         ]);
    //         $entry->delete();
    //         session()->flash('success', 'Entry deleted successfully.');
    //     }
    // }

    public function performDelete($id)
    {
        $entry = Ledger::find($id);
        if (!$entry) {
            session()->flash('error', 'Entry not found.');
            return;
        }

        // 1. If this was a transfer (In or Out), find the mirrored 'Child'
        $childEntry = Ledger::where('parent_id', $entry->id)->first();

        if ($childEntry) {
            // 2. THE REAL SAFETY CHECK: Check the balance of the Target Dept
            // We calculate if the target dept still has the stock that was transferred in.
            $targetBalance = Ledger::getBalance($childEntry->department, $childEntry->thread_type, $childEntry->shade_code);

            // If current balance is LESS than what we transferred in,
            // it means some of it was already moved or dispatched elsewhere.
            if ($targetBalance < ($childEntry->qty_in ?: $childEntry->qty_out)) {
                session()->flash('error', "Cannot delete! Some of this stock has already been moved out of " . strtoupper($childEntry->department) . ".");
                return;
            }

            // 3. Delete the mirrored entry
            $childEntry->delete();
        }

        // 4. Handle the "Parent" link (if deleting from the target side first)
        if ($entry->parent_id) {
            $parentEntry = Ledger::find($entry->parent_id);
            if ($parentEntry) $parentEntry->delete();
        }

        // 5. Audit and Delete
        AuditLog::create([
            'action' => 'DELETED',
            'details' => "{$entry->thread_type} {$entry->shade_code}: removed from {$entry->department}."
        ]);

        $entry->delete();
        session()->flash('success', 'Entry and linked transfers deleted successfully.');
    }

    public function addNewShade()
    {
        if (!empty($this->shade_code)) {
            $this->shade_code = strtoupper($this->shade_code);
            $status = Shade::firstOrCreate(['code' => $this->shade_code]);
            if ($status->wasRecentlyCreated) {
                session()->flash('success', 'New shade added to master list.');
            } else {
                session()->flash('info', 'Shade already exists in master list.');
            }
        }
    }

    public function render()
    {
        $query = Ledger::where('department', $this->currentDept);

        if ($this->viewMode === 'daily') {
            $query->where('entry_date', $this->filterDate);
        }
        // Fetch shades only if user has typed something
        // $suggestedShades = [];
        // if (strlen($this->shade_code) > 0) {
        //     $suggestedShades = \App\Models\Shade::where('code', 'like', $this->shade_code . '%')
        //         ->take(10)
        //         ->get();
        // }
        return view('livewire.department-ledger', [
            'entries' => $query->orderBy('created_at', 'desc')
                ->get(),
            // 'suggestedShades' => $suggestedShades // Send this to the UI
        ]);
    }
}

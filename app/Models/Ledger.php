<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ledger extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'entry_date',
        'entry_time',
        'department',
        'thread_type',
        'shade_code',
        'additional_info',
        'qty_in',
        'qty_out',
        'status',
        'parent_id',
        'is_opening',
        'customer_id',
    ];

    // Helper to calculate balance for a specific thread/shade in a department
    public static function getBalance($dept, $type, $shade): float
    {
        // $data = self::where('department', $dept)
        //     ->where('thread_type', $type)
        //     ->where('shade_code', $shade)
        //     ->selectRaw('SUM(qty_in) - SUM(qty_out) as balance')
        //     ->first();
        // return $data->balance ?? 0;
        // Fix: More efficient single-value retrieval
        return (float) self::where('department', $dept)
            ->where('thread_type', $type)
            ->where('shade_code', $shade)
            ->selectRaw('SUM(qty_in) - SUM(qty_out) as balance')
            ->value('balance') ?? 0;
    }

    public const FLOW_RULES = [
        'raw_storage'        => ['rewind_process', 'coning'],                                             // 1 -> 2
        'rewind_process'     => ['damaged_rewind', 'rewind_storage', 'dyeing', 'coning'],        // 2 -> 3, 4, 5, 11
        'damaged_rewind'     => ['rewind_process'],                                         // 3 -> 2
        'rewind_storage'     => ['dyeing', 'coning'],                                         // 4 -> 5, 11
        'dyeing'             => ['wet_storage', 'faulty_dyed', 'oven', 'coning', 'fd_rewind_process'], // 5 -> 6, 7, 8, 10, 11
        'wet_storage'        => ['oven', 'coning'],                                             // 6 -> 10, 11
        'faulty_dyed'        => ['fd_rewind_process', 'dyeing', 'oven', 'coning'],                 // 7 -> 5, 8, 10, 11
        'fd_rewind_process'  => ['dyeing', 'fd_rewind_storage'],                             // 8 -> 5, 9
        'fd_rewind_storage'  => ['dyeing', 'coning'],                                         // 9 -> 5, 11
        'oven'               => ['coning'],                                                         // 10 -> 11
        'coning'             => ['packaging'],                                                     // 11 -> 12
        'packaging'          => ['dispatched'],                                                 // 12 -> 13
        'dispatched'         => ['Suppliers'],                                                             // 13 (End)
    ];

    public const INWARD_RULES = [
        'raw_storage'       => ['Factory'], // Raw materials come from Factory
        'rewind_process'    => ['raw_storage', 'damaged_rewind'], // From Raw Storage or Damaged Rewind
        'damaged_rewind'    => ['rewind_process'], // From Rewind Process
        'rewind_storage'    => ['Factory', 'rewind_process'], // From Rewind Process
        'dyeing'            => ['rewind_process', 'rewind_storage', 'faulty_dyed', 'fd_rewind_process', 'fd_rewind_storage'], // From Rewind Process, Rewind Storage, Faulty Dyed, FD Rewind Process, FD Rewind Storage
        'wet_storage'       => ['dyeing'], // From Dyeing
        'faulty_dyed'       => ['dyeing'], // From Dyeing
        'fd_rewind_process' => ['dyeing', 'faulty_dyed'], // From Dyeing or Faulty Dyed
        'fd_rewind_storage' => ['fd_rewind_process'], // From FD Rewind Process
        'oven'              => ['dyeing', 'wet_storage'], // From Dyeing or Wet Storage
        'coning'            => ['rewind_process', 'rewind_storage', 'dyeing', 'wet_storage', 'faulty_dyed', 'fd_rewind_storage', 'oven', 'raw_storage'], // From multiple departments
        'packaging'         => ['coning'], // From Coning
        'dispatched'        => ['packaging'], // From Packaging
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}

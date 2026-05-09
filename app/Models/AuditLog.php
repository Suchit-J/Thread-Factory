<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = ['action', 'details', 'user_id', 'user_name'];

    public static function record(string $action, string $details): void
    {
        static::create([
            'action'    => $action,
            'details'   => $details,
            'user_id'   => auth()->id(),
            'user_name' => auth()->user()?->name ?? 'System',
        ]);
    }
}

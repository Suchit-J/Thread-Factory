<?php

namespace App\Providers;

use App\Models\Ledger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    // Packaging stock (cones) below which a low-stock alert fires per thread type
    public const LOW_STOCK_THRESHOLD = [
        '2/60' => 50,
        '3/68' => 30,
    ];

    public function register(): void {}

    public function boot(): void
    {
        View::composer('components.layouts.app', function ($view) {
            if (!auth()->check()) {
                $view->with('stockAlerts', []);
                return;
            }

            $alerts = [];
            foreach (self::LOW_STOCK_THRESHOLD as $type => $threshold) {
                $balance = (float) Ledger::where('department', 'packaging')
                    ->where('thread_type', $type)
                    ->sum(DB::raw('qty_in - qty_out'));

                if ($balance < $threshold) {
                    $alerts[] = [
                        'type'      => $type,
                        'balance'   => $balance,
                        'threshold' => $threshold,
                    ];
                }
            }

            $view->with('stockAlerts', $alerts);
        });
    }
}

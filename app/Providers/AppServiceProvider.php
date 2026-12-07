<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $helpers = app_path('helpers.php');
        if (file_exists($helpers)) {
            require_once $helpers;
        }
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            try {
                $query = Product::active()
                    ->whereColumn('stock', '<=', 'reorder_point')
                    ->orderBy('stock', 'asc');

                $view->with('lowStockCount', (clone $query)->count());
                $view->with('lowStock', $query->limit(5)->get());
            } catch (\Throwable $e) {
                $view->with('lowStockCount', 0);
                $view->with('lowStock', collect());
            }
        });
    }
}

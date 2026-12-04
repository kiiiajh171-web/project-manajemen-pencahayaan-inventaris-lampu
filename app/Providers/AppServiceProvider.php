<?php

namespace App\Providers;

use App\Models\Lamp;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Aplikasi memakai Bootstrap, bukan Tailwind (default pagination Laravel).
        Paginator::useBootstrapFive();

        // Notifikasi stok menipis tampil otomatis di seluruh halaman admin.
        ViewFacade::composer('layouts.admin', function (View $view): void {
            $lowStockLamps = Lamp::lowStock()->with('category')->orderBy('stock')->get();

            $view->with([
                'globalLowStockCount' => $lowStockLamps->count(),
                'globalLowStockLamps' => $lowStockLamps->take(5),
            ]);
        });
    }
}

<?php

namespace App\Providers;

use App\Models\Alert;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $view->with('unreadAlerts', Alert::unresolved()->count());
                $view->with('pendingOrders', PurchaseOrder::whereIn('status', ['pending', 'draft'])->count());
            }
        });
    }
}

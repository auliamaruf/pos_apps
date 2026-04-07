<?php

namespace App\Providers;

use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\StockAdjustment;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Observers\ItemObserver;
use App\Observers\PurchaseOrderObserver;
use App\Observers\StockAdjustmentObserver;
use App\Observers\TransactionObserver;
use App\Observers\TransactionItemObserver;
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
        Item::observe(ItemObserver::class);
        StockAdjustment::observe(StockAdjustmentObserver::class);
        Transaction::observe(TransactionObserver::class);
        TransactionItem::observe(TransactionItemObserver::class);
        PurchaseOrder::observe(PurchaseOrderObserver::class);
    }
}

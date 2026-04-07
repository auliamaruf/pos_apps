<?php

namespace App\Observers;

use App\Models\StockAdjustment;

class StockAdjustmentObserver
{
    /**
     * Handle the StockAdjustment "created" event.
     */
    public function created(StockAdjustment $stockAdjustment): void
    {
        $item = $stockAdjustment->item;

        if ($stockAdjustment->type === 'in') {
            $item->increment('stock', $stockAdjustment->quantity);
        } else {
            $item->decrement('stock', $stockAdjustment->quantity);
        }
    }

    /**
     * Handle the StockAdjustment "deleted" event.
     */
    public function deleted(StockAdjustment $stockAdjustment): void
    {
        $item = $stockAdjustment->item;

        // Reverse the effect
        if ($stockAdjustment->type === 'in') {
            $item->decrement('stock', $stockAdjustment->quantity);
        } else {
            $item->increment('stock', $stockAdjustment->quantity);
        }
    }
}

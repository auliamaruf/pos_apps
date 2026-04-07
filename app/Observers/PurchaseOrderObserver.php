<?php

namespace App\Observers;

use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Log;

class PurchaseOrderObserver
{
    /**
     * Handle the PurchaseOrder "updated" event.
     */
    public function updated(PurchaseOrder $purchaseOrder): void
    {
        Log::info('PO Updated: ' . $purchaseOrder->id . ' Status: ' . $purchaseOrder->status);
        
        // If status changed to 'received' or 'completed', increase stock
        if ($purchaseOrder->isDirty('status') && 
            in_array($purchaseOrder->status, ['received', 'completed']) &&
            $purchaseOrder->getOriginal('status') !== 'received' &&
            $purchaseOrder->getOriginal('status') !== 'completed') {
            
            Log::info('Triggering stock increase for PO: ' . $purchaseOrder->id);
            
            foreach ($purchaseOrder->items as $poItem) {
                $item = $poItem->item;
                if ($item) {
                    $item->increment('stock', $poItem->quantity_ordered);
                    Log::info('Incremented stock for Item: ' . $item->id . ' by ' . $poItem->quantity_ordered);
                }
            }
        }
    }
}

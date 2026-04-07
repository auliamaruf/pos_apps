<?php

namespace App\Observers;

use App\Models\Item;

class ItemObserver
{
    /**
     * Generate SKU automatically before creating a new item.
     * Format: [PREFIX]-[CATEGORY]-[BRANCH]-[SEQUENCE]
     * Example: ITM-GEN-01-0001
     */
    public function creating(Item $item): void
    {
        if (empty($item->sku)) {
            $item->sku = $this->generateSku($item);
        }
    }

    private function generateSku(Item $item): string
    {
        // Category prefix (first 3 chars, uppercased)
        $categoryPrefix = 'GEN';
        if ($item->category_id && $item->category) {
            $categoryPrefix = strtoupper(substr($item->category->name, 0, 3));
        }

        // Branch prefix (2-digit branch ID)
        $branchPrefix = str_pad($item->branch_id, 2, '0', STR_PAD_LEFT);

        // Sequence: count existing items in this branch + 1
        $sequence = Item::where('branch_id', $item->branch_id)->count() + 1;
        $sequenceStr = str_pad($sequence, 4, '0', STR_PAD_LEFT);

        $sku = "ITM-{$categoryPrefix}-{$branchPrefix}-{$sequenceStr}";

        // Ensure uniqueness by appending random suffix if collision
        while (Item::where('sku', $sku)->exists()) {
            $sequenceStr = str_pad(++$sequence, 4, '0', STR_PAD_LEFT);
            $sku = "ITM-{$categoryPrefix}-{$branchPrefix}-{$sequenceStr}";
        }

        return $sku;
    }
}

<?php

namespace App\Filament\Resources\PurchaseOrders\Pages;

use App\Filament\Resources\PurchaseOrders\PurchaseOrderResource;
use App\Models\PurchaseOrder;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreatePurchaseOrder extends CreateRecord
{
    protected static string $resource = PurchaseOrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tenant = Filament::getTenant();

        // Auto-generate PO number if not provided
        if (empty($data['po_number'])) {
            $data['po_number'] = PurchaseOrder::generatePoNumber($tenant->id);
        }

        $data['user_id'] = auth()->id();
        $data['branch_id'] = $tenant->id;

        return $data;
    }
}

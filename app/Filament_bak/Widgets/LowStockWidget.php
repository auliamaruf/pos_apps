<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockWidget extends BaseWidget
{
    protected static ?string $heading = '⚠️ Low Stock Alerts';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Item::query()
                    ->when(
                        Filament::getTenant(),
                        fn ($q, $tenant) => $q->where('branch_id', $tenant->id)
                    )
                    ->where('is_active', true)
                    ->whereColumn('stock', '<=', 'minimum_stock')
                    ->orderBy('stock')
            )
            ->columns([
                TextColumn::make('sku')
                    ->label('SKU')
                    ->badge()
                    ->color('gray')
                    ->copyable(),
                TextColumn::make('name')
                    ->searchable()
                    ->description(fn ($record) => $record->category?->name),
                TextColumn::make('stock')
                    ->badge()
                    ->color('danger')
                    ->suffix(fn ($record) => ' ' . ($record->unit?->short_name ?? 'pcs')),
                TextColumn::make('minimum_stock')
                    ->label('Min. Stock')
                    ->badge()
                    ->color('warning'),
                TextColumn::make('selling_price')
                    ->label('Price')
                    ->money('IDR'),
            ])
            ->paginated([5, 10]);
    }
}

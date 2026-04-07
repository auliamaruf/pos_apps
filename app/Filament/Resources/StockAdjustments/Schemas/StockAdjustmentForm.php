<?php

namespace App\Filament\Resources\StockAdjustments\Schemas;

use App\Models\Item;
use Filament\Facades\Filament;
use Filament\Schemas\Schema;

class StockAdjustmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Stock Adjustment Transaction')
                    ->icon('heroicon-o-adjustments-vertical')
                    ->components([
                        \Filament\Forms\Components\Select::make('item_id')
                            ->label('Item')
                            ->options(fn () => Item::where('is_active', true)
                                ->when(Filament::getTenant(), fn ($q, $tenant) => $q->where('branch_id', $tenant->id))
                                ->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                        \Filament\Forms\Components\Select::make('type')
                            ->label('Adjustment Type')
                            ->options([
                                'in' => 'Stock In (+)',
                                'out' => 'Stock Out (-)',
                            ])
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('quantity')
                            ->label('Adjustment Qty')
                            ->numeric()
                            ->required()
                            ->minValue(0.01),
                        \Filament\Forms\Components\DatePicker::make('adjustment_date')
                            ->label('Adjustment Date')
                            ->default(now())
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('reason')
                            ->label('Reason / Reference')
                            ->placeholder('e.g. Broken item, Correction')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        \Filament\Forms\Components\Textarea::make('notes')
                            ->columnSpanFull(),
                        \Filament\Forms\Components\Hidden::make('user_id')
                            ->default(fn () => auth()->id()),
                    ])->columns(2),
            ]);
    }
}

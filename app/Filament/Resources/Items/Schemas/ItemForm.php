<?php

namespace App\Filament\Resources\Items\Schemas;

use App\Models\Category;
use App\Models\Tax;
use App\Models\Unit;
use Filament\Schemas\Schema;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Item Information')
                    ->description('Basic product information')
                    ->icon('heroicon-o-archive-box')
                    ->components([
                        \Filament\Forms\Components\TextInput::make('sku')
                            ->label('SKU')
                            ->placeholder('Auto-generated if left blank')
                            ->unique(\App\Models\Item::class, 'sku', ignoreRecord: true)
                            ->helperText('Leave blank to auto-generate SKU'),
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->unique(\App\Models\Item::class, 'name', ignoreRecord: true),
                        \Filament\Forms\Components\Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        \Filament\Forms\Components\Select::make('unit_id')
                            ->label('Unit')
                            ->relationship('unit', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        \Filament\Forms\Components\Select::make('tax_id')
                            ->label('Tax')
                            ->relationship('tax', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Pricing')
                    ->description('Purchase and selling prices')
                    ->icon('heroicon-o-currency-dollar')
                    ->components([
                        \Filament\Forms\Components\TextInput::make('purchase_price')
                            ->label('Purchase Price')
                            ->numeric()
                            ->required()
                            ->prefix('Rp')
                            ->default(0),
                        \Filament\Forms\Components\TextInput::make('selling_price')
                            ->label('Selling Price')
                            ->numeric()
                            ->required()
                            ->prefix('Rp')
                            ->default(0),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Stock')
                    ->description('Inventory and stock settings')
                    ->icon('heroicon-o-cube')
                    ->components([
                        \Filament\Forms\Components\TextInput::make('stock')
                            ->numeric()
                            ->required()
                            ->default(0),
                        \Filament\Forms\Components\TextInput::make('minimum_stock')
                            ->label('Minimum Stock')
                            ->numeric()
                            ->required()
                            ->default(0)
                            ->helperText('Alert when stock falls below this value'),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Media & Description')
                    ->collapsed()
                    ->components([
                        \Filament\Forms\Components\FileUpload::make('image')
                            ->image()
                            ->directory('items')
                            ->nullable()
                            ->columnSpanFull(),
                        \Filament\Forms\Components\Textarea::make('description')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}

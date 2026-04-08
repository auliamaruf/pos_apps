<?php

namespace App\Filament\Resources\PurchaseOrders\Schemas;

use App\Models\Item;
use App\Models\PurchaseOrder;
use Filament\Facades\Filament;
use Filament\Schemas\Schema;

class PurchaseOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Purchase Order Details')
                    ->icon('heroicon-o-document-text')
                    ->components([
                        \Filament\Forms\Components\TextInput::make('po_number')
                            ->label('PO Number')
                            ->placeholder('Auto-generated')
                            ->unique(PurchaseOrder::class, 'po_number', ignoreRecord: true)
                            ->helperText('Leave blank to auto-generate'),
                        \Filament\Forms\Components\Select::make('supplier_id')
                            ->label('Supplier')
                            ->relationship('supplier', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        \Filament\Forms\Components\DatePicker::make('order_date')
                            ->label('Order Date')
                            ->required()
                            ->default(now()),
                        \Filament\Forms\Components\DatePicker::make('expected_date')
                            ->label('Expected Delivery Date')
                            ->after('order_date'),
                        \Filament\Forms\Components\Select::make('status')
                            ->options([
                                'draft'     => 'Draft',
                                'ordered'   => 'Ordered',
                                'partial'   => 'Partially Received',
                                'received'  => 'Fully Received',
                                'cancelled' => 'Cancelled',
                            ])
                            ->required()
                            ->default('draft'),
                        \Filament\Forms\Components\DatePicker::make('due_date')
                            ->label('Payment Due Date')
                            ->helperText('Tanggal jatuh tempo pembayaran ke supplier'),
                        \Filament\Forms\Components\Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Order Items')
                    ->icon('heroicon-o-shopping-cart')
                    ->components([
                        \Filament\Forms\Components\Repeater::make('items')
                            ->relationship('items')
                            ->schema([
                                \Filament\Forms\Components\Select::make('item_id')
                                    ->label('Item')
                                    ->options(fn () => Item::where('is_active', true)
                                        ->when(Filament::getTenant(), fn ($q, $tenant) => $q->where('branch_id', $tenant->id))
                                        ->pluck('name', 'id'))
                                    ->searchable()
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        if ($state) {
                                            $item = Item::find($state);
                                            $set('unit_price', $item?->purchase_price ?? 0);
                                        }
                                    })
                                    ->columnSpan(3),
                                \Filament\Forms\Components\TextInput::make('quantity_ordered')
                                    ->label('Qty')
                                    ->numeric()
                                    ->required()
                                    ->default(1)
                                    ->minValue(1)
                                    ->reactive()
                                    ->afterStateUpdated(fn ($state, callable $get, callable $set) =>
                                        $set('subtotal', ($state ?? 0) * ($get('unit_price') ?? 0) - ($get('discount_amount') ?? 0) + ($get('tax_amount') ?? 0))
                                    )
                                    ->columnSpan(1),
                                \Filament\Forms\Components\TextInput::make('unit_price')
                                    ->label('Unit Price')
                                    ->numeric()
                                    ->required()
                                    ->prefix('Rp')
                                    ->reactive()
                                    ->afterStateUpdated(fn ($state, callable $get, callable $set) =>
                                        $set('subtotal', ($get('quantity_ordered') ?? 0) * ($state ?? 0) - ($get('discount_amount') ?? 0) + ($get('tax_amount') ?? 0))
                                    )
                                    ->columnSpan(2),
                                \Filament\Forms\Components\TextInput::make('discount_amount')
                                    ->label('Discount')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->default(0)
                                    ->columnSpan(2),
                                \Filament\Forms\Components\TextInput::make('tax_amount')
                                    ->label('Tax')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->default(0)
                                    ->columnSpan(2),
                                \Filament\Forms\Components\TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->dehydrated()
                                    ->default(0)
                                    ->columnSpan(2),
                            ])
                            ->columns(12)
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => Item::find($state['item_id'])?->name ?? 'New Item')
                            ->addActionLabel('Add Item')
                            ->columnSpanFull(),
                    ]),

                \Filament\Schemas\Components\Section::make('Summary')
                    ->icon('heroicon-o-calculator')
                    ->components([
                        \Filament\Forms\Components\TextInput::make('subtotal')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled()
                            ->dehydrated(),
                        \Filament\Forms\Components\TextInput::make('tax_amount')
                            ->label('Total Tax')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled()
                            ->dehydrated(),
                        \Filament\Forms\Components\TextInput::make('discount_amount')
                            ->label('Total Discount')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),
                        \Filament\Forms\Components\TextInput::make('total_amount')
                            ->label('Grand Total')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled()
                            ->dehydrated(),
                        \Filament\Forms\Components\TextInput::make('paid_amount')
                            ->label('Paid Amount')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $total = $get('total_amount') ?? 0;
                                if ($state >= $total && $total > 0) {
                                    $set('payment_status', 'paid');
                                } elseif ($state > 0) {
                                    $set('payment_status', 'partial');
                                } else {
                                    $set('payment_status', 'unpaid');
                                }
                            }),
                        \Filament\Forms\Components\Select::make('payment_status')
                            ->label('Payment Status')
                            ->options([
                                'unpaid' => 'Unpaid',
                                'partial' => 'Partial',
                                'paid' => 'Paid',
                            ])
                            ->required()
                            ->default('unpaid'),
                    ])->columns(2),
            ]);
    }
}

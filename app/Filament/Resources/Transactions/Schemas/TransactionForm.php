<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transaction Details')
                    ->components([
                        TextInput::make('invoice_number')
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('branch_id')
                            ->relationship('branch', 'name')
                            ->disabled(),
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->disabled(),
                        Select::make('customer_id')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('payment_method_id')
                            ->relationship('paymentMethod', 'name')
                            ->required(),
                        TextInput::make('payable_amount')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled(),
                        TextInput::make('paid_amount')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                        TextInput::make('change_amount')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled(),
                        Select::make('status')
                            ->options([
                                'paid' => 'Paid',
                                'partial' => 'Partial',
                                'cancelled' => 'Cancelled',
                            ])
                            ->required(),
                        Textarea::make('notes')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}

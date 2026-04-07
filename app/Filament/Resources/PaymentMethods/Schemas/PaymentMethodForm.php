<?php

namespace App\Filament\Resources\PaymentMethods\Schemas;

use Filament\Schemas\Schema;

class PaymentMethodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Payment Method Information')
                    ->components([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->unique(\App\Models\PaymentMethod::class, 'name', ignoreRecord: true),
                        \Filament\Forms\Components\Select::make('type')
                            ->options([
                                'cash' => 'Cash',
                                'bank_transfer' => 'Bank Transfer',
                                'e_wallet' => 'E-Wallet',
                                'credit_card' => 'Credit Card',
                                'other' => 'Other',
                            ])
                            ->required(),
                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}

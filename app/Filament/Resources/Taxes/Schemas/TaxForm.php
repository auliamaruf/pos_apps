<?php

namespace App\Filament\Resources\Taxes\Schemas;

use Filament\Schemas\Schema;

class TaxForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Tax Information')
                    ->components([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->unique(\App\Models\Tax::class, 'name', ignoreRecord: true),
                        \Filament\Forms\Components\TextInput::make('percentage')
                            ->numeric()
                            ->required()
                            ->suffix('%')
                            ->minValue(0)
                            ->maxValue(100),
                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}

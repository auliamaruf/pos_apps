<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Schemas\Schema;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Unit Information')
                    ->components([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->unique(\App\Models\Unit::class, 'name', ignoreRecord: true),
                        \Filament\Forms\Components\TextInput::make('short_name')
                            ->required()
                            ->maxLength(10),
                    ])->columns(2),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Discounts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DiscountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('General Information')
                    ->components([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('code')
                            ->label('Promo Code')
                            ->unique(\App\Models\Discount::class, 'code', ignoreRecord: true)
                            ->helperText('Kosongkan jika ingin diskon otomatis (berdasarkan minimal belanja)'),
                        Select::make('type')
                            ->options([
                                'fixed' => 'Nominal Tetap (Rp)',
                                'percentage' => 'Persentase (%)',
                            ])
                            ->required()
                            ->reactive(),
                        TextInput::make('value')
                            ->label('Besaran Diskon')
                            ->numeric()
                            ->required()
                            ->prefix(fn ($get) => $get('type') === 'percentage' ? '%' : 'Rp'),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Safety & Constraints')
                    ->components([
                        TextInput::make('min_purchase_amount')
                            ->label('Minimal Belanja')
                            ->numeric()
                            ->default(0)
                            ->prefix('Rp'),
                        TextInput::make('max_discount_amount')
                            ->label('Maksimal Potongan')
                            ->numeric()
                            ->prefix('Rp')
                            ->helperText('Hanya berlaku untuk tipe persentase'),
                        Toggle::make('is_combinable')
                            ->label('Bisa Ditumpuk?')
                            ->default(true)
                            ->helperText('Boleh digabung dengan diskon lain'),
                        TextInput::make('priority')
                            ->label('Prioritas')
                            ->numeric()
                            ->default(0)
                            ->helperText('Urutan penerapan diskon (semakin besar semakin akhir)'),
                        TextInput::make('usage_limit')
                            ->label('Kuota Pemakaian')
                            ->numeric()
                            ->helperText('Kosongkan untuk tanpa batas'),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Availability')
                    ->components([
                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai'),
                        DatePicker::make('end_date')
                            ->label('Tanggal Berakhir'),
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Discounts\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DiscountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('code')
                    ->label('Code')
                    ->searchable()
                    ->badge()
                    ->color('gray')
                    ->placeholder('Otomatis'),
                TextColumn::make('value')
                    ->label('Diskon')
                    ->formatStateUsing(fn ($record) => $record->type === 'percentage' ? $record->value . '%' : 'Rp ' . number_format($record->value, 0, ',', '.')),
                TextColumn::make('used_count')
                    ->label('Terpakai')
                    ->badge()
                    ->color('info')
                    ->description(fn ($record) => $record->usage_limit ? "/ {$record->usage_limit}" : ''),
                IconColumn::make('is_combinable')
                    ->label('Setumpuk')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('start_date')
                    ->label('Mulai')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('end_date')
                    ->label('Hingga')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'fixed' => 'Nominal',
                        'percentage' => 'Persentase',
                    ]),
                \Filament\Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->defaultSort('priority', 'desc');
    }
}

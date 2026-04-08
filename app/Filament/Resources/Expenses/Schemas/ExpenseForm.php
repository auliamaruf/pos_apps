<?php

namespace App\Filament\Resources\Expenses\Schemas;

use App\Models\Expense;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Expense Information')
                    ->components([
                        TextInput::make('expense_number')
                            ->default(fn () => Expense::generateExpenseNumber(auth()->user()->branch_id ?? 1))
                            ->required()
                            ->disabled()
                            ->dehydrated(),
                        Select::make('category')
                            ->options([
                                'Operational' => 'Operational',
                                'Rent'        => 'Rent',
                                'Salary'      => 'Salary',
                                'Utility'     => 'Utility',
                                'Other'       => 'Other',
                            ])
                            ->required()
                            ->searchable(),
                        TextInput::make('amount')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                        DatePicker::make('date')
                            ->default(now())
                            ->required(),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('attachment')
                            ->directory('expenses-attachments')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}

<?php

namespace App\Filament\Widgets;

use App\Models\Expense;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class CashFlowStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalSales = Transaction::where('status', 'paid')
            ->orWhere('status', 'partial')
            ->sum('payable_amount');

        $totalCollected = Transaction::where('status', 'paid')
            ->orWhere('status', 'partial')
            ->sum('paid_amount');

        $totalExpenses = Expense::sum('amount');

        $netCash = $totalCollected - $totalExpenses;

        return [
            Stat::make('Total Penjualan', Number::currency($totalSales, 'IDR'))
                ->description('Total nilai transaksi penjualan')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Total Pengeluaran', Number::currency($totalExpenses, 'IDR'))
                ->description('Total kas keluar operasional')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
            Stat::make('Saldo Kas Bersih', Number::currency($netCash, 'IDR'))
                ->description('Total kas terkumpul - pengeluaran')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color($netCash >= 0 ? 'success' : 'danger'),
        ];
    }
}

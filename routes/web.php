<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/print-invoice/{transaction}', function (\App\Models\Transaction $transaction) {
    $transaction->load(['branch', 'user', 'customer', 'items.item']);
    return \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['transaction' => $transaction])
        ->stream("invoice-{$transaction->invoice_number}.pdf");
})->name('print-invoice')->middleware(['auth']);

Route::get('/pos', \App\Livewire\Pos\PosTerminal::class)
    ->name('pos.terminal')
    ->middleware(['auth']);

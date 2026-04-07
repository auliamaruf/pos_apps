<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $transaction->invoice_number }}</title>
    <style>
        body {
            font-family: 'Courier', monospace;
            font-size: 12px;
            color: #333;
            max-width: 300px; /* Typical thermal printer width */
            margin: 0 auto;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .border-t { border-top: 1px dashed #666; margin-top: 5px; padding-top: 5px; }
        .border-b { border-bottom: 1px dashed #666; margin-bottom: 5px; padding-bottom: 5px; }
        .my-2 { margin: 10px 0; }
        .flex { display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 2px 0; }
    </style>
</head>
<body>
    <div class="text-center">
        <h2 style="margin-bottom: 5px;">{{ $transaction->branch->name }}</h2>
        <p style="margin-top: 0;">{{ $transaction->branch->address }}<br>Telp: {{ $transaction->branch->phone }}</p>
    </div>

    <div class="border-t">
        <div class="flex">
            <span>No. INV:</span>
            <span>{{ $transaction->invoice_number }}</span>
        </div>
        <div class="flex">
            <span>Date:</span>
            <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="flex">
            <span>Cashier:</span>
            <span>{{ $transaction->user->name }}</span>
        </div>
        <div class="flex">
            <span>Cust:</span>
            <span>{{ $transaction->customer->name ?? 'Guest' }}</span>
        </div>
    </div>

    <table class="border-t border-b">
        @foreach($transaction->items as $item)
            <tr>
                <td colspan="3" class="font-bold">{{ $item->item->name }}</td>
            </tr>
            <tr>
                <td>{{ $item->quantity }} x {{ number_format($item->unit_price, 0) }}</td>
                <td class="text-right">Rp {{ number_format($item->subtotal, 0) }}</td>
            </tr>
        @endforeach
    </table>

    <div class="my-2">
        <div class="flex">
            <span>Subtotal:</span>
            <span class="text-right">Rp {{ number_format($transaction->total_amount, 0) }}</span>
        </div>
        <div class="flex">
            <span>Tax:</span>
            <span class="text-right">Rp {{ number_format($transaction->tax_amount, 0) }}</span>
        </div>
        <div class="flex font-bold" style="font-size: 14px; margin-top: 5px;">
            <span>TOTAL:</span>
            <span class="text-right">Rp {{ number_format($transaction->payable_amount, 0) }}</span>
        </div>
        <div class="flex" style="margin-top: 10px;">
            <span>Paid:</span>
            <span class="text-right">Rp {{ number_format($transaction->paid_amount, 0) }}</span>
        </div>
        <div class="flex">
            <span>Change:</span>
            <span class="text-right">Rp {{ number_format($transaction->change_amount, 0) }}</span>
        </div>
    </div>

    <div class="text-center border-t" style="margin-top: 20px;">
        <p>Thank you for shopping!</p>
        <p>Powered by Antigravity POS</p>
    </div>
</body>
</html>

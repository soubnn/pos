<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Invoice {{ $sale->invoice_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>@media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } .no-print { display: none; } }</style>
</head>
<body>
<div class="container py-4">
    <div class="no-print mb-3"><button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i> Print Invoice</button> <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Back</a></div>
    <div class="invoice-container border rounded p-4">
        <div class="invoice-header">
            <div class="invoice-company">
                @if($settings && $settings->logo)<img src="{{ asset('storage/'.$settings->logo) }}" height="50" class="mb-2"><br>@endif
                <h2>{{ $settings->company_name ?? 'POS Store' }}</h2>
                <p class="text-muted mb-0">{{ $settings->address ?? '' }}<br>{{ $settings->phone ?? '' }}</p>
            </div>
            <div class="invoice-details">
                <h3>INVOICE</h3>
                <p><strong>{{ $sale->invoice_number }}</strong></p>
                <p>Date: {{ $sale->created_at->format('M d, Y') }}</p>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6"><h6 class="text-muted">Bill To:</h6><strong>{{ $sale->customer->customer_name ?? 'Walk-in Customer' }}</strong>
                @if($sale->customer)<br>{{ $sale->customer->phone }}<br>{{ $sale->customer->email }}<br>{{ $sale->customer->address }}@endif
            </div>
            <div class="col-md-6 text-end"><h6 class="text-muted">Payment Info:</h6><p>Method: {{ ucfirst(str_replace('_',' ',$sale->payment_method)) }}<br>Status: <span class="badge badge-{{ $sale->payment_status }}">{{ ucfirst($sale->payment_status) }}</span><br>Cashier: {{ $sale->creator->name }}</p></div>
        </div>
        <table class="table table-bordered"><thead style="background:#f8f9fa;"><tr><th>#</th><th>Product</th><th>Price</th><th>Qty</th><th class="text-end">Total</th></tr></thead><tbody>
        @foreach($sale->items as $i => $item)
        <tr><td>{{ $i+1 }}</td><td>{{ $item->product->product_name ?? 'N/A' }}</td><td>${{ number_format($item->unit_price,2) }}</td><td>{{ $item->quantity }}</td><td class="text-end">${{ number_format($item->total,2) }}</td></tr>
        @endforeach
        </tbody></table>
        <div class="row"><div class="col-md-6"></div><div class="col-md-6">
            <table class="table table-borderless"><tbody>
                <tr><td>Subtotal</td><td class="text-end">${{ number_format($sale->subtotal,2) }}</td></tr>
                <tr><td>Discount</td><td class="text-end text-danger">-${{ number_format($sale->discount,2) }}</td></tr>
                <tr><td>Tax</td><td class="text-end">${{ number_format($sale->tax,2) }}</td></tr>
                <tr style="border-top:2px solid #000;"><td class="fw-bold fs-5">Grand Total</td><td class="text-end fw-bold fs-5">${{ number_format($sale->grand_total,2) }}</td></tr>
            </tbody></table>
        </div></div>
        <div class="text-center text-muted mt-4"><small>Thank you for your business!</small></div>
    </div>
</div>
</body></html>

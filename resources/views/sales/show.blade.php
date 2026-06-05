@extends('layouts.app')
@section('title', 'Sale #'.$sale->invoice_number)
@section('content')
<div class="page-header"><h1>Sale {{ $sale->invoice_number }}</h1><div><a href="{{ route('sales.invoice', $sale) }}" class="btn btn-primary" target="_blank"><i class="bi bi-file-text me-1"></i> Invoice</a> <a href="{{ route('sales.receipt', $sale) }}" class="btn btn-success" target="_blank"><i class="bi bi-printer me-1"></i> Receipt</a> <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a></div></div>
<div class="row g-3">
    <div class="col-md-4"><div class="card"><div class="card-header">Sale Info</div><div class="card-body">
        <p><strong>Invoice:</strong> {{ $sale->invoice_number }}</p>
        <p><strong>Customer:</strong> {{ $sale->customer->customer_name ?? 'Walk-in' }}</p>
        <p><strong>Cashier:</strong> {{ $sale->creator->name }}</p>
        <p><strong>Payment:</strong> {{ ucfirst(str_replace('_',' ',$sale->payment_method)) }}</p>
        <p><strong>Status:</strong> <span class="badge badge-{{ $sale->payment_status }}">{{ ucfirst($sale->payment_status) }}</span></p>
        <p><strong>Date:</strong> {{ $sale->created_at->format('M d, Y H:i:s') }}</p>
        <hr>
        <p>Subtotal: ${{ number_format($sale->subtotal, 2) }}</p>
        <p>Discount: -${{ number_format($sale->discount, 2) }}</p>
        <p>Tax: ${{ number_format($sale->tax, 2) }}</p>
        <p class="fw-bold fs-5">Total: ${{ number_format($sale->grand_total, 2) }}</p>
    </div></div></div>
    <div class="col-md-8"><div class="card"><div class="card-header">Items</div><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead><tbody>
        @foreach($sale->items as $item)
        <tr><td>{{ $item->product->product_name ?? 'Deleted' }}</td><td>${{ number_format($item->unit_price, 2) }}</td><td>{{ $item->quantity }}</td><td class="fw-bold">${{ number_format($item->total, 2) }}</td></tr>
        @endforeach
    </tbody></table></div></div></div></div>
</div>
@endsection

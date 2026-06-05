@extends('layouts.app')
@section('title', 'Purchase Details')
@section('content')
<div class="page-header"><h1>Purchase #{{ $purchase->invoice_number ?? $purchase->id }}</h1><a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="row g-3">
    <div class="col-md-4"><div class="card"><div class="card-body">
        <p><strong>Supplier:</strong> {{ $purchase->supplier->supplier_name }}</p>
        <p><strong>Invoice:</strong> {{ $purchase->invoice_number ?? 'N/A' }}</p>
        <p><strong>Date:</strong> {{ $purchase->created_at->format('M d, Y H:i') }}</p>
        <p class="fw-bold fs-5">Total: ${{ number_format($purchase->total_amount, 2) }}</p>
    </div></div></div>
    <div class="col-md-8"><div class="card"><div class="card-header">Items</div><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Product</th><th>Qty</th><th>Unit Cost</th><th>Total</th></tr></thead><tbody>
        @foreach($purchase->items as $item)<tr><td>{{ $item->product->product_name }}</td><td>{{ $item->quantity }}</td><td>${{ number_format($item->unit_cost, 2) }}</td><td class="fw-bold">${{ number_format($item->unit_cost * $item->quantity, 2) }}</td></tr>@endforeach
    </tbody></table></div></div></div></div>
</div>
@endsection

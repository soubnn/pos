@extends('layouts.app')
@section('title', 'Sales')
@section('content')
<div class="page-header"><h1>Sales</h1></div>
<div class="filter-bar"><form class="d-flex gap-2 flex-wrap w-100" method="GET">
    <input type="text" name="search" class="form-control" placeholder="Invoice #..." value="{{ request('search') }}" style="max-width:200px;">
    <select name="payment_status" class="form-select"><option value="">All Status</option><option value="paid" {{ request('payment_status')=='paid'?'selected':'' }}>Paid</option><option value="pending" {{ request('payment_status')=='pending'?'selected':'' }}>Pending</option></select>
    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i></button><a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Clear</a>
</form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
@forelse($sales as $sale)
<tr><td><strong>{{ $sale->invoice_number }}</strong></td><td>{{ $sale->customer->customer_name ?? 'Walk-in' }}</td><td>{{ $sale->items->count() }}</td><td class="fw-bold">${{ number_format($sale->grand_total, 2) }}</td><td class="text-capitalize">{{ str_replace('_',' ',$sale->payment_method) }}</td>
<td><span class="badge badge-{{ $sale->payment_status }}">{{ ucfirst($sale->payment_status) }}</span></td><td>{{ $sale->created_at->format('M d, H:i') }}</td>
<td><a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a> <a href="{{ route('sales.invoice', $sale) }}" class="btn btn-sm btn-outline-primary" target="_blank"><i class="bi bi-file-text"></i></a> <a href="{{ route('sales.receipt', $sale) }}" class="btn btn-sm btn-outline-success" target="_blank"><i class="bi bi-printer"></i></a></td></tr>
@empty<tr><td colspan="8" class="text-center text-muted py-4">No sales</td></tr>@endforelse
</tbody></table></div></div></div>
<div class="mt-3 d-flex justify-content-center">{{ $sales->links() }}</div>
@endsection

@extends('layouts.app')
@section('title', 'Sales Report')
@section('content')
<div class="page-header"><h1><i class="bi bi-graph-up-arrow me-2"></i>Sales Report</h1></div>
<div class="filter-bar"><form class="d-flex gap-2 flex-wrap w-100" method="GET">
    <select name="period" class="form-select"><option value="daily" {{ $period=='daily'?'selected':'' }}>Daily</option><option value="weekly" {{ $period=='weekly'?'selected':'' }}>Weekly</option><option value="monthly" {{ $period=='monthly'?'selected':'' }}>Monthly</option><option value="yearly" {{ $period=='yearly'?'selected':'' }}>Yearly</option><option value="custom" {{ $period=='custom'?'selected':'' }}>Custom Range</option></select>
    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}"><input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
</form></div>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="kpi-card kpi-primary"><div class="kpi-info-section"><div class="kpi-label">Total Revenue</div><div class="kpi-value">${{ number_format($totalSales, 2) }}</div></div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-info"><div class="kpi-info-section"><div class="kpi-label">Total Sales</div><div class="kpi-value">{{ $salesCount }}</div></div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-success"><div class="kpi-info-section"><div class="kpi-label">Total Tax</div><div class="kpi-value">${{ number_format($totalTax, 2) }}</div></div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-warning"><div class="kpi-info-section"><div class="kpi-label">Total Discount</div><div class="kpi-value">${{ number_format($totalDiscount, 2) }}</div></div></div></div>
</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Customer</th><th>Subtotal</th><th>Tax</th><th>Discount</th><th>Total</th><th>Payment</th><th>Date</th></tr></thead><tbody>
@forelse($sales as $sale)
<tr><td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_number }}</a></td><td>{{ $sale->customer->customer_name ?? 'Walk-in' }}</td><td>${{ number_format($sale->subtotal,2) }}</td><td>${{ number_format($sale->tax,2) }}</td><td>${{ number_format($sale->discount,2) }}</td><td class="fw-bold">${{ number_format($sale->grand_total,2) }}</td><td class="text-capitalize">{{ str_replace('_',' ',$sale->payment_method) }}</td><td>{{ $sale->created_at->format('M d, H:i') }}</td></tr>
@empty<tr><td colspan="8" class="text-center text-muted py-4">No sales for this period</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

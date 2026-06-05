@extends('layouts.app')
@section('title', 'Product Report')
@section('content')
<div class="page-header"><h1><i class="bi bi-bar-chart-line me-2"></i>Product Report</h1></div>
<div class="filter-bar"><form class="d-flex gap-2 w-100" method="GET">
    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}"><input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i></button>
</form></div>
<div class="card"><div class="card-header">Top Selling Products</div><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>#</th><th>Product</th><th>Qty Sold</th><th>Revenue</th></tr></thead><tbody>
@forelse($topProducts as $i => $item)
<tr><td>{{ $i+1 }}</td><td class="fw-bold">{{ $item->product->product_name ?? 'Deleted' }}</td><td>{{ $item->total_qty }}</td><td class="fw-bold">${{ number_format($item->total_revenue,2) }}</td></tr>
@empty<tr><td colspan="4" class="text-center text-muted py-4">No data</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

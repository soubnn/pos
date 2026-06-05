@extends('layouts.app')
@section('title', 'Inventory Report')
@section('content')
<div class="page-header"><h1><i class="bi bi-boxes me-2"></i>Inventory Report</h1></div>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="kpi-card kpi-info"><div class="kpi-info-section"><div class="kpi-label">Total Products</div><div class="kpi-value">{{ $products->count() }}</div></div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-primary"><div class="kpi-info-section"><div class="kpi-label">Cost Value</div><div class="kpi-value">${{ number_format($totalValue,2) }}</div></div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-success"><div class="kpi-info-section"><div class="kpi-label">Retail Value</div><div class="kpi-value">${{ number_format($totalRetailValue,2) }}</div></div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-warning"><div class="kpi-info-section"><div class="kpi-label">Low Stock</div><div class="kpi-value">{{ $lowStock->count() }}</div></div></div></div>
</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Product</th><th>Category</th><th>Stock</th><th>Cost Price</th><th>Sell Price</th><th>Cost Value</th><th>Retail Value</th></tr></thead><tbody>
@foreach($products as $p)
<tr><td class="fw-bold">{{ $p->product_name }}</td><td>{{ $p->category->category_name ?? '-' }}</td>
<td><span class="fw-bold {{ $p->stock <= 0 ? 'stock-out' : ($p->stock <= 10 ? 'stock-low' : 'stock-ok') }}">{{ $p->stock }}</span></td>
<td>${{ number_format($p->purchase_price,2) }}</td><td>${{ number_format($p->price,2) }}</td>
<td>${{ number_format($p->stock * $p->purchase_price,2) }}</td><td>${{ number_format($p->stock * $p->price,2) }}</td></tr>
@endforeach
</tbody></table></div></div></div>
@endsection

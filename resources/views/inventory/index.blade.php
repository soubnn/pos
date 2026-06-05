@extends('layouts.app')
@section('title', 'Inventory')
@section('content')
<div class="page-header"><h1>Inventory Management</h1></div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="kpi-card kpi-warning"><div class="kpi-info-section"><div class="kpi-label">Low Stock</div><div class="kpi-value">{{ $lowStockCount }}</div></div><div class="kpi-icon icon-warning"><i class="bi bi-exclamation-triangle"></i></div></div></div>
    <div class="col-md-4"><div class="kpi-card kpi-danger"><div class="kpi-info-section"><div class="kpi-label">Out of Stock</div><div class="kpi-value">{{ $outOfStockCount }}</div></div><div class="kpi-icon icon-danger"><i class="bi bi-x-circle"></i></div></div></div>
    <div class="col-md-4"><div class="kpi-card kpi-info"><div class="kpi-info-section"><div class="kpi-label">Stock Value</div><div class="kpi-value">${{ number_format($totalStockValue, 2) }}</div></div><div class="kpi-icon icon-info"><i class="bi bi-currency-dollar"></i></div></div></div>
</div>
<div class="filter-bar"><form class="d-flex gap-2 flex-wrap w-100" method="GET">
    <div class="input-group" style="max-width:280px;"><span class="input-group-text"><i class="bi bi-search"></i></span><input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}"></div>
    <select name="stock_status" class="form-select"><option value="">All Stock</option><option value="low" {{ request('stock_status')=='low'?'selected':'' }}>Low Stock (≤10)</option><option value="out" {{ request('stock_status')=='out'?'selected':'' }}>Out of Stock</option><option value="in" {{ request('stock_status')=='in'?'selected':'' }}>In Stock (&gt;10)</option></select>
    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i></button><a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">Clear</a>
</form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Product</th><th>Category</th><th>Current Stock</th><th>Cost Price</th><th>Stock Value</th><th>Adjust</th></tr></thead><tbody>
@forelse($products as $p)
<tr>
    <td class="fw-bold">{{ $p->product_name }}</td><td>{{ $p->category->category_name ?? '-' }}</td>
    <td><span class="fw-bold {{ $p->stock <= 0 ? 'stock-out' : ($p->stock <= 10 ? 'stock-low' : 'stock-ok') }}">{{ $p->stock }}</span></td>
    <td>${{ number_format($p->purchase_price, 2) }}</td><td>${{ number_format($p->stock * $p->purchase_price, 2) }}</td>
    <td>
        <form action="{{ route('inventory.adjust', $p) }}" method="POST" class="d-flex gap-1">@csrf
            <select name="adjustment_type" class="form-select form-select-sm" style="width:90px;"><option value="add">Add</option><option value="subtract">Subtract</option><option value="set">Set</option></select>
            <input type="number" name="quantity" class="form-control form-control-sm" min="0" placeholder="Qty" style="width:70px;" required>
            <button class="btn btn-sm btn-primary"><i class="bi bi-check"></i></button>
        </form>
    </td>
</tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">No products</td></tr>@endforelse
</tbody></table></div></div></div>
<div class="mt-3 d-flex justify-content-center">{{ $products->links() }}</div>
@endsection

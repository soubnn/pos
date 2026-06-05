@extends('layouts.app')
@section('title', $product->product_name)

@section('content')
<div class="page-header">
    <h1>{{ $product->product_name }}</h1>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="" class="img-fluid rounded mb-3" style="max-height: 200px;">
                @else
                    <div class="py-5 text-muted"><i class="bi bi-image" style="font-size: 64px;"></i></div>
                @endif
                <h5 class="fw-bold">{{ $product->product_name }}</h5>
                <span class="badge {{ $product->status ? 'bg-success' : 'bg-danger' }}">{{ $product->status ? 'Active' : 'Inactive' }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Product Details</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><td class="text-muted" width="150">Category</td><td class="fw-medium">{{ $product->category->category_name ?? '-' }}</td></tr>
                    <tr><td class="text-muted">SKU</td><td><code>{{ $product->sku }}</code></td></tr>
                    <tr><td class="text-muted">Barcode</td><td><code>{{ $product->barcode ?? '-' }}</code></td></tr>
                    <tr><td class="text-muted">Selling Price</td><td class="fw-bold">${{ number_format($product->price, 2) }}</td></tr>
                    <tr><td class="text-muted">Purchase Price</td><td>${{ number_format($product->purchase_price, 2) }}</td></tr>
                    <tr><td class="text-muted">Profit Margin</td><td class="text-success fw-bold">${{ number_format($product->price - $product->purchase_price, 2) }}</td></tr>
                    <tr><td class="text-muted">Stock</td><td><span class="{{ $product->stock <= 0 ? 'stock-out' : ($product->stock <= 10 ? 'stock-low' : 'stock-ok') }} fw-bold">{{ $product->stock }} units</span></td></tr>
                    <tr><td class="text-muted">Created</td><td>{{ $product->created_at->format('M d, Y H:i') }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

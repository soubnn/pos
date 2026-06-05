@extends('layouts.app')
@section('title', 'Products')

@section('content')
<div class="page-header">
    <h1>Products</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Product</a>
</div>

<div class="filter-bar">
    <form class="d-flex gap-2 flex-wrap w-100" method="GET">
        <div class="input-group" style="max-width: 280px;">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
        </div>
        <select name="category" class="form-select">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i> Clear</a>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Cost</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" class="product-thumb" alt="">
                                @else
                                    <div class="product-thumb-placeholder"><i class="bi bi-box"></i></div>
                                @endif
                                <strong>{{ $product->product_name }}</strong>
                            </div>
                        </td>
                        <td><code>{{ $product->sku }}</code></td>
                        <td>{{ $product->category->category_name ?? '-' }}</td>
                        <td class="fw-bold">${{ number_format($product->price, 2) }}</td>
                        <td>${{ number_format($product->purchase_price, 2) }}</td>
                        <td>
                            <span class="{{ $product->stock <= 0 ? 'stock-out' : ($product->stock <= 10 ? 'stock-low' : 'stock-ok') }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            <span class="status-dot {{ $product->status ? 'active' : 'inactive' }}"></span>
                            {{ $product->status ? 'Active' : 'Inactive' }}
                        </td>
                        <td>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No products found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $products->links() }}</div>
@endsection

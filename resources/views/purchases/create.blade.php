@extends('layouts.app')
@section('title', 'New Purchase')
@section('content')
<div class="page-header"><h1>New Purchase</h1><a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="card"><div class="card-body">
<form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">@csrf
    <div class="row g-3 mb-4">
        <div class="col-md-6"><label class="form-label">Supplier *</label><select name="supplier_id" class="form-select" required><option value="">Select Supplier</option>@foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->supplier_name }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Invoice Number</label><input type="text" name="invoice_number" class="form-control" placeholder="Optional"></div>
    </div>
    <h6 class="fw-bold mb-3">Items</h6>
    <div id="purchaseItems">
        <div class="row g-2 mb-2 purchase-item">
            <div class="col-md-5"><select name="items[0][product_id]" class="form-select" required><option value="">Select Product</option>@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->product_name }} (Stock: {{ $p->stock }})</option>@endforeach</select></div>
            <div class="col-md-2"><input type="number" name="items[0][quantity]" class="form-control" placeholder="Qty" min="1" required></div>
            <div class="col-md-3"><input type="number" name="items[0][unit_cost]" class="form-control" placeholder="Unit Cost" step="0.01" min="0" required></div>
            <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.purchase-item').remove()"><i class="bi bi-trash"></i></button></div>
        </div>
    </div>
    <button type="button" class="btn btn-sm btn-outline-primary mt-2 mb-4" onclick="addPurchaseItem()"><i class="bi bi-plus me-1"></i> Add Item</button>
    <div><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Save Purchase</button></div>
</form></div></div>
@endsection
@push('scripts')
<script>
let itemIndex = 1;
function addPurchaseItem() {
    const html = `<div class="row g-2 mb-2 purchase-item">
        <div class="col-md-5"><select name="items[${itemIndex}][product_id]" class="form-select" required><option value="">Select Product</option>@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->product_name }}</option>@endforeach</select></div>
        <div class="col-md-2"><input type="number" name="items[${itemIndex}][quantity]" class="form-control" placeholder="Qty" min="1" required></div>
        <div class="col-md-3"><input type="number" name="items[${itemIndex}][unit_cost]" class="form-control" placeholder="Unit Cost" step="0.01" min="0" required></div>
        <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.purchase-item').remove()"><i class="bi bi-trash"></i></button></div>
    </div>`;
    document.getElementById('purchaseItems').insertAdjacentHTML('beforeend', html);
    itemIndex++;
}
</script>
@endpush

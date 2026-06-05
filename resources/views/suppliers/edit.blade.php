@extends('layouts.app')
@section('title', 'Edit Supplier')
@section('content')
<div class="page-header"><h1>Edit Supplier</h1><a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="card"><div class="card-body"><form action="{{ route('suppliers.update', $supplier) }}" method="POST">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Supplier Name *</label><input type="text" name="supplier_name" class="form-control" value="{{ old('supplier_name', $supplier->supplier_name) }}" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $supplier->phone) }}"></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $supplier->email) }}"></div>
<div class="col-md-6"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="1">{{ old('address', $supplier->address) }}</textarea></div>
<div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Update</button></div>
</div></form></div></div>
@endsection

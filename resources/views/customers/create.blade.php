@extends('layouts.app')
@section('title', 'Add Customer')
@section('content')
<div class="page-header"><h1>Add Customer</h1><a href="{{ route('customers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="card"><div class="card-body">
    <form action="{{ route('customers.store') }}" method="POST">@csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Customer Name *</label><input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" required>@error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone') }}"></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}"></div>
            <div class="col-md-6"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="1">{{ old('address') }}</textarea></div>
            <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Save Customer</button></div>
        </div>
    </form>
</div></div>
@endsection

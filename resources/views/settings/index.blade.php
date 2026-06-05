@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<div class="page-header"><h1><i class="bi bi-gear me-2"></i>Settings</h1></div>
<div class="card"><div class="card-body">
<form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Company Name *</label><input type="text" name="company_name" class="form-control" value="{{ old('company_name', $settings->company_name) }}" required></div>
    <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $settings->phone) }}"></div>
    <div class="col-md-6"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2">{{ old('address', $settings->address) }}</textarea></div>
    <div class="col-md-3"><label class="form-label">Tax Percentage *</label><div class="input-group"><input type="number" name="tax_percentage" class="form-control" value="{{ old('tax_percentage', $settings->tax_percentage) }}" step="0.01" min="0" max="100" required><span class="input-group-text">%</span></div></div>
    <div class="col-md-3"><label class="form-label">Currency *</label><input type="text" name="currency" class="form-control" value="{{ old('currency', $settings->currency ?? '$') }}" required></div>
    <div class="col-md-6"><label class="form-label">Company Logo</label><input type="file" name="logo" class="form-control" accept="image/*">
        @if($settings->logo)<div class="mt-2"><img src="{{ asset('storage/'.$settings->logo) }}" height="50" class="rounded"></div>@endif
    </div>
    <div class="col-md-6"><label class="form-label">Receipt Footer</label><textarea name="receipt_footer" class="form-control" rows="2" placeholder="Thank you for shopping with us!">{{ old('receipt_footer', $settings->receipt_footer) }}</textarea></div>
    <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Save Settings</button></div>
</div>
</form></div></div>
@endsection

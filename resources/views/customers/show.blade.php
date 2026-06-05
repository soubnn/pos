@extends('layouts.app')
@section('title', $customer->customer_name)
@section('content')
<div class="page-header"><h1>{{ $customer->customer_name }}</h1><a href="{{ route('customers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card"><div class="card-header">Customer Info</div><div class="card-body">
            <p><i class="bi bi-phone me-2"></i>{{ $customer->phone ?? 'N/A' }}</p>
            <p><i class="bi bi-envelope me-2"></i>{{ $customer->email ?? 'N/A' }}</p>
            <p><i class="bi bi-geo-alt me-2"></i>{{ $customer->address ?? 'N/A' }}</p>
            <p><i class="bi bi-calendar me-2"></i>Since {{ $customer->created_at->format('M d, Y') }}</p>
        </div></div>
    </div>
    <div class="col-md-8">
        <div class="card"><div class="card-header">Purchase History</div><div class="card-body p-0">
            <div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Amount</th><th>Payment</th><th>Date</th></tr></thead><tbody>
                @forelse($customer->sales as $sale)
                <tr>
                    <td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_number }}</a></td>
                    <td class="fw-bold">${{ number_format($sale->grand_total, 2) }}</td>
                    <td class="text-capitalize">{{ str_replace('_', ' ', $sale->payment_method) }}</td>
                    <td>{{ $sale->created_at->format('M d, Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-3">No purchases yet</td></tr>
                @endforelse
            </tbody></table></div>
        </div></div>
    </div>
</div>
@endsection

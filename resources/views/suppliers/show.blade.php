@extends('layouts.app')
@section('title', $supplier->supplier_name)
@section('content')
<div class="page-header">
    <h1>{{ $supplier->supplier_name }}</h1><a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Supplier Info</div>
            <div class="card-body">
                <p><i class="bi bi-phone me-2"></i>{{ $supplier->phone ?? 'N/A' }}</p>
                <p><i class="bi bi-envelope me-2"></i>{{ $supplier->email ?? 'N/A' }}</p>
                <p><i class="bi bi-geo-alt me-2"></i>{{ $supplier->address ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Purchase History</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supplier->purchases as $p)<tr>
                                <td>{{ $p->invoice_number ?? 'N/A' }}</td>
                                <td class="fw-bold">${{ number_format($p->total_amount, 2) }}</td>
                                <td>{{ $p->created_at->format('M d, Y') }}</td>
                            </tr>
                            @empty<tr>
                                <td colspan="3" class="text-center text-muted py-3">No purchases</td>
                            </tr>@endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Purchases')
@section('content')
<div class="page-header"><h1>Purchases</h1><a href="{{ route('purchases.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New Purchase</a></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Supplier</th><th>Amount</th><th>Date</th><th>Actions</th></tr></thead><tbody>
@forelse($purchases as $p)
<tr><td>{{ $p->invoice_number ?? 'N/A' }}</td><td class="fw-bold">{{ $p->supplier->supplier_name }}</td><td class="fw-bold">${{ number_format($p->total_amount, 2) }}</td><td>{{ $p->created_at->format('M d, Y') }}</td>
<td><a href="{{ route('purchases.show', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-4">No purchases</td></tr>@endforelse
</tbody></table></div></div></div>
<div class="mt-3 d-flex justify-content-center">{{ $purchases->links() }}</div>
@endsection

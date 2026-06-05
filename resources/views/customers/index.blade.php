@extends('layouts.app')
@section('title', 'Customers')

@section('content')
<div class="page-header">
    <h1>Customers</h1>
    <a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Customer</a>
</div>

<div class="filter-bar">
    <form class="d-flex gap-2 w-100" method="GET">
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control" placeholder="Search customers..." value="{{ request('search') }}">
        </div>
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Clear</a>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Total Purchases</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td class="fw-bold">{{ $customer->customer_name }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>{{ $customer->email ?? '-' }}</td>
                        <td><span class="badge bg-info">{{ $customer->sales->count() }}</span></td>
                        <td>
                            <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No customers</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $customers->links() }}</div>
@endsection

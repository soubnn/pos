@extends('layouts.app')
@section('title', 'Suppliers')
@section('content')
<div class="page-header"><h1>Suppliers</h1><a href="{{ route('suppliers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Supplier</a></div>
<div class="filter-bar"><form class="d-flex gap-2 w-100" method="GET"><div class="input-group" style="max-width:300px;"><span class="input-group-text"><i class="bi bi-search"></i></span><input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}"></div><button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button><a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Clear</a></form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Purchases</th><th>Actions</th></tr></thead><tbody>
@forelse($suppliers as $sup)
<tr><td class="fw-bold">{{ $sup->supplier_name }}</td><td>{{ $sup->phone ?? '-' }}</td><td>{{ $sup->email ?? '-' }}</td><td><span class="badge bg-info">{{ $sup->purchases->count() }}</span></td>
<td><a href="{{ route('suppliers.show', $sup) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a> <a href="{{ route('suppliers.edit', $sup) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a> <form action="{{ route('suppliers.destroy', $sup) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-4">No suppliers</td></tr>@endforelse
</tbody></table></div></div></div>
<div class="mt-3 d-flex justify-content-center">{{ $suppliers->links() }}</div>
@endsection

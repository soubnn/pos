@extends('layouts.app')
@section('title', 'Expenses')
@section('content')
<div class="page-header"><h1>Expenses</h1><a href="{{ route('expenses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Expense</a></div>
<div class="filter-bar"><form class="d-flex gap-2 flex-wrap w-100" method="GET">
    <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}" style="max-width:200px;">
    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}"><input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i></button><a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary">Clear</a>
    <div class="ms-auto"><span class="fw-bold">Total: ${{ number_format($totalExpenses, 2) }}</span></div>
</form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Title</th><th>Amount</th><th>Date</th><th>Note</th><th>Actions</th></tr></thead><tbody>
@forelse($expenses as $exp)
<tr><td class="fw-bold">{{ $exp->title }}</td><td class="fw-bold text-danger">${{ number_format($exp->amount, 2) }}</td><td>{{ $exp->expense_date->format('M d, Y') }}</td><td>{{ Str::limit($exp->note, 40) }}</td>
<td><a href="{{ route('expenses.edit', $exp) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a> <form action="{{ route('expenses.destroy', $exp) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-4">No expenses</td></tr>@endforelse
</tbody></table></div></div></div>
<div class="mt-3 d-flex justify-content-center">{{ $expenses->links() }}</div>
@endsection

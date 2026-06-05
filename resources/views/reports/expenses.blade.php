@extends('layouts.app')
@section('title', 'Expense Report')
@section('content')
<div class="page-header"><h1><i class="bi bi-wallet2 me-2"></i>Expense Report</h1></div>
<div class="filter-bar"><form class="d-flex gap-2 w-100" method="GET">
    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}"><input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i></button>
    <div class="ms-auto fw-bold">Total: ${{ number_format($totalExpenses,2) }}</div>
</form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Title</th><th>Amount</th><th>Date</th><th>Note</th></tr></thead><tbody>
@forelse($expenses as $e)
<tr><td class="fw-bold">{{ $e->title }}</td><td class="text-danger fw-bold">${{ number_format($e->amount,2) }}</td><td>{{ $e->expense_date->format('M d, Y') }}</td><td>{{ Str::limit($e->note, 50) }}</td></tr>
@empty<tr><td colspan="4" class="text-center text-muted py-4">No expenses</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

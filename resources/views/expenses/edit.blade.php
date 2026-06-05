@extends('layouts.app')
@section('title', 'Edit Expense')
@section('content')
<div class="page-header"><h1>Edit Expense</h1><a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="card"><div class="card-body"><form action="{{ route('expenses.update', $expense) }}" method="POST">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" value="{{ old('title', $expense->title) }}" required></div>
<div class="col-md-3"><label class="form-label">Amount *</label><div class="input-group"><span class="input-group-text">$</span><input type="number" name="amount" class="form-control" value="{{ old('amount', $expense->amount) }}" step="0.01" required></div></div>
<div class="col-md-3"><label class="form-label">Date *</label><input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" required></div>
<div class="col-12"><label class="form-label">Note</label><textarea name="note" class="form-control" rows="2">{{ old('note', $expense->note) }}</textarea></div>
<div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Update</button></div>
</div></form></div></div>
@endsection

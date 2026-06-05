@extends('layouts.app')
@section('title', 'Add Expense')
@section('content')
<div class="page-header"><h1>Add Expense</h1><a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="card"><div class="card-body"><form action="{{ route('expenses.store') }}" method="POST">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" value="{{ old('title') }}" required></div>
<div class="col-md-3"><label class="form-label">Amount *</label><div class="input-group"><span class="input-group-text">$</span><input type="number" name="amount" class="form-control" value="{{ old('amount') }}" step="0.01" min="0.01" required></div></div>
<div class="col-md-3"><label class="form-label">Date *</label><input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', date('Y-m-d')) }}" required></div>
<div class="col-12"><label class="form-label">Note</label><textarea name="note" class="form-control" rows="2">{{ old('note') }}</textarea></div>
<div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Save</button></div>
</div></form></div></div>
@endsection

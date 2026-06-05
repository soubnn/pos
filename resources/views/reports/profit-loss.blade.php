@extends('layouts.app')
@section('title', 'Profit & Loss')
@section('content')
<div class="page-header"><h1><i class="bi bi-piggy-bank me-2"></i>Profit &amp; Loss Report</h1></div>
<div class="filter-bar"><form class="d-flex gap-2 w-100" method="GET">
    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}"><input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i></button>
</form></div>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold"><i class="bi bi-arrow-up-circle text-success me-2"></i>Revenue</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><td>Total Revenue (Sales)</td><td class="text-end fw-bold text-success">${{ number_format($totalRevenue,2) }}</td></tr>
                </table>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header fw-bold"><i class="bi bi-arrow-down-circle text-danger me-2"></i>Costs &amp; Expenses</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><td>Cost of Goods Sold (COGS)</td><td class="text-end">${{ number_format($totalCOGS,2) }}</td></tr>
                    <tr><td>Operating Expenses</td><td class="text-end">${{ number_format($totalExpenses,2) }}</td></tr>
                    <tr class="border-top"><td class="fw-bold">Total Costs</td><td class="text-end fw-bold text-danger">${{ number_format($totalCOGS + $totalExpenses,2) }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card" style="border-left: 4px solid {{ $netProfit >= 0 ? 'var(--success)' : 'var(--danger)' }};">
            <div class="card-body text-center py-5">
                <h6 class="text-muted mb-2">GROSS PROFIT</h6>
                <h2 class="fw-bold {{ $grossProfit >= 0 ? 'text-success' : 'text-danger' }}">${{ number_format($grossProfit,2) }}</h2>
                <hr>
                <h6 class="text-muted mb-2">NET PROFIT</h6>
                <h1 class="fw-bold {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 36px;">
                    ${{ number_format($netProfit,2) }}
                </h1>
                <span class="badge {{ $netProfit >= 0 ? 'bg-success' : 'bg-danger' }} mt-2" style="font-size: 14px;">
                    {{ $netProfit >= 0 ? '↑ Profit' : '↓ Loss' }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection

<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'creator']);

        if ($request->filled('search')) {
            $query->where('invoice_number', 'like', "%{$request->search}%");
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->latest()->paginate(15)->withQueryString();
        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'creator', 'items.product']);
        return view('sales.show', compact('sale'));
    }

    public function invoice(Sale $sale)
    {
        $sale->load(['customer', 'creator', 'items.product']);
        $settings = \App\Models\Setting::first();
        return view('invoices.invoice', compact('sale', 'settings'));
    }

    public function receipt(Sale $sale)
    {
        $sale->load(['customer', 'creator', 'items.product']);
        $settings = \App\Models\Setting::first();
        return view('invoices.receipt', compact('sale', 'settings'));
    }
}

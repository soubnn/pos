<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $period = $request->get('period', 'daily');
        $dateFrom = $request->get('date_from', Carbon::today()->toDateString());
        $dateTo = $request->get('date_to', Carbon::today()->toDateString());

        $query = Sale::with(['customer', 'creator']);

        switch ($period) {
            case 'daily':
                $query->whereDate('created_at', $dateFrom);
                break;
            case 'weekly':
                $query->whereBetween('created_at', [
                    Carbon::parse($dateFrom)->startOfWeek(),
                    Carbon::parse($dateFrom)->endOfWeek(),
                ]);
                break;
            case 'monthly':
                $query->whereMonth('created_at', Carbon::parse($dateFrom)->month)
                      ->whereYear('created_at', Carbon::parse($dateFrom)->year);
                break;
            case 'yearly':
                $query->whereYear('created_at', Carbon::parse($dateFrom)->year);
                break;
            case 'custom':
                $query->whereBetween('created_at', [
                    Carbon::parse($dateFrom)->startOfDay(),
                    Carbon::parse($dateTo)->endOfDay(),
                ]);
                break;
        }

        $sales = $query->latest()->get();
        $totalSales = $sales->sum('grand_total');
        $totalTax = $sales->sum('tax');
        $totalDiscount = $sales->sum('discount');
        $salesCount = $sales->count();

        return view('reports.sales', compact(
            'sales', 'totalSales', 'totalTax', 'totalDiscount',
            'salesCount', 'period', 'dateFrom', 'dateTo'
        ));
    }

    public function products(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', Carbon::today()->toDateString());

        $topProducts = SaleItem::select('product_id')
            ->selectRaw('SUM(quantity) as total_qty')
            ->selectRaw('SUM(total) as total_revenue')
            ->whereHas('sale', function ($q) use ($dateFrom, $dateTo) {
                $q->whereBetween('created_at', [
                    Carbon::parse($dateFrom)->startOfDay(),
                    Carbon::parse($dateTo)->endOfDay(),
                ]);
            })
            ->groupBy('product_id')
            ->with('product')
            ->orderByDesc('total_qty')
            ->get();

        return view('reports.products', compact('topProducts', 'dateFrom', 'dateTo'));
    }

    public function inventory()
    {
        $products = Product::with('category')
            ->orderBy('stock', 'asc')
            ->get();

        $totalValue = $products->sum(fn($p) => $p->stock * $p->purchase_price);
        $totalRetailValue = $products->sum(fn($p) => $p->stock * $p->price);
        $lowStock = $products->filter(fn($p) => $p->stock <= 10 && $p->stock > 0);
        $outOfStock = $products->filter(fn($p) => $p->stock <= 0);

        return view('reports.inventory', compact(
            'products', 'totalValue', 'totalRetailValue', 'lowStock', 'outOfStock'
        ));
    }

    public function expenses(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', Carbon::today()->toDateString());

        $expenses = Expense::whereBetween('expense_date', [$dateFrom, $dateTo])
            ->orderBy('expense_date', 'desc')
            ->get();

        $totalExpenses = $expenses->sum('amount');

        return view('reports.expenses', compact('expenses', 'totalExpenses', 'dateFrom', 'dateTo'));
    }

    public function profitLoss(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', Carbon::today()->toDateString());

        $totalRevenue = Sale::whereBetween('created_at', [
            Carbon::parse($dateFrom)->startOfDay(),
            Carbon::parse($dateTo)->endOfDay(),
        ])->sum('grand_total');

        $totalCOGS = SaleItem::whereHas('sale', function ($q) use ($dateFrom, $dateTo) {
            $q->whereBetween('created_at', [
                Carbon::parse($dateFrom)->startOfDay(),
                Carbon::parse($dateTo)->endOfDay(),
            ]);
        })->get()->sum(function ($item) {
            return ($item->product->purchase_price ?? 0) * $item->quantity;
        });

        $totalExpenses = Expense::whereBetween('expense_date', [$dateFrom, $dateTo])->sum('amount');

        $grossProfit = $totalRevenue - $totalCOGS;
        $netProfit = $grossProfit - $totalExpenses;

        return view('reports.profit-loss', compact(
            'totalRevenue', 'totalCOGS', 'totalExpenses',
            'grossProfit', 'netProfit', 'dateFrom', 'dateTo'
        ));
    }
}

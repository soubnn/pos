<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // KPI Cards
        $todaySales = Sale::whereDate('created_at', $today)->sum('grand_total');
        $monthlySales = Sale::where('created_at', '>=', $startOfMonth)->sum('grand_total');
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $lowStockProducts = Product::lowStock(10)->with('category')->get();
        $totalExpenses = Expense::where('expense_date', '>=', $startOfMonth)->sum('amount');

        // Recent sales
        $recentSales = Sale::with(['customer', 'creator'])
            ->latest()
            ->take(10)
            ->get();

        // Revenue chart data (last 12 months)
        $revenueData = [];
        $revenueLabels = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenueLabels[] = $month->format('M Y');
            $revenueData[] = Sale::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('grand_total');
        }

        // Sales chart data (last 7 days)
        $salesChartData = [];
        $salesChartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $salesChartLabels[] = $date->format('D, M d');
            $salesChartData[] = Sale::whereDate('created_at', $date)->count();
        }

        // Today's sales count
        $todaySalesCount = Sale::whereDate('created_at', $today)->count();

        return view('dashboard.index', compact(
            'todaySales',
            'monthlySales',
            'totalProducts',
            'totalCustomers',
            'lowStockProducts',
            'totalExpenses',
            'recentSales',
            'revenueData',
            'revenueLabels',
            'salesChartData',
            'salesChartLabels',
            'todaySalesCount'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->lowStock(10);
            } elseif ($request->stock_status === 'out') {
                $query->where('stock', 0);
            } elseif ($request->stock_status === 'in') {
                $query->where('stock', '>', 10);
            }
        }

        $products = $query->orderBy('stock', 'asc')->paginate(20)->withQueryString();
        $lowStockCount = Product::lowStock(10)->count();
        $outOfStockCount = Product::where('stock', 0)->count();
        $totalStockValue = Product::selectRaw('SUM(stock * purchase_price) as value')->value('value') ?? 0;

        return view('inventory.index', compact('products', 'lowStockCount', 'outOfStockCount', 'totalStockValue'));
    }

    public function adjustStock(Request $request, Product $product)
    {
        $request->validate([
            'adjustment_type' => 'required|in:add,subtract,set',
            'quantity' => 'required|integer|min:0',
            'reason' => 'nullable|string|max:255',
        ]);

        switch ($request->adjustment_type) {
            case 'add':
                $product->increment('stock', $request->quantity);
                break;
            case 'subtract':
                if ($product->stock < $request->quantity) {
                    return back()->with('error', 'Cannot subtract more than current stock.');
                }
                $product->decrement('stock', $request->quantity);
                break;
            case 'set':
                $product->update(['stock' => $request->quantity]);
                break;
        }

        return back()->with('success', "Stock updated for {$product->product_name}.");
    }
}

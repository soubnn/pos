<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\HeldSale;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $customers = Customer::orderBy('customer_name')->get();
        $heldSales = HeldSale::where('created_by', auth()->id())
            ->with('customer')
            ->latest()
            ->get();
        $settings = Setting::first();
        $taxPercentage = $settings->tax_percentage ?? 0;

        return view('pos.index', compact('categories', 'customers', 'heldSales', 'taxPercentage'));
    }

    public function getProducts(Request $request)
    {
        $query = Product::active()->with('category');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->where('stock', '>', 0)->get();

        return response()->json($products);
    }

    public function processSale(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'cart.*.product_id' => 'required|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'cart.*.unit_price' => 'required|numeric|min:0',
            'customer_id' => 'nullable|exists:customers,id',
            'discount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,card,upi,bank_transfer',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $cart = $request->cart;
                $subtotal = 0;

                // Validate stock and calculate subtotal
                foreach ($cart as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Insufficient stock for {$product->product_name}. Available: {$product->stock}");
                    }
                    $subtotal += $item['unit_price'] * $item['quantity'];
                }

                $settings = Setting::first();
                $taxPercentage = $settings->tax_percentage ?? 0;
                $discount = $request->discount ?? 0;
                $tax = ($subtotal - $discount) * ($taxPercentage / 100);
                $grandTotal = $subtotal - $discount + $tax;

                // Create sale
                $sale = Sale::create([
                    'invoice_number' => Sale::generateInvoiceNumber(),
                    'customer_id' => $request->customer_id,
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'discount' => $discount,
                    'grand_total' => $grandTotal,
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'paid',
                    'created_by' => auth()->id(),
                ]);

                // Create sale items & update stock
                foreach ($cart as $item) {
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total' => $item['unit_price'] * $item['quantity'],
                    ]);

                    Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Sale completed successfully!',
                    'sale_id' => $sale->id,
                    'invoice_number' => $sale->invoice_number,
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function holdSale(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'customer_id' => 'nullable|exists:customers,id',
            'reference' => 'nullable|string|max:255',
        ]);

        HeldSale::create([
            'customer_id' => $request->customer_id,
            'cart_data' => $request->cart,
            'reference' => $request->reference ?? 'Hold #' . (HeldSale::count() + 1),
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sale held successfully!',
        ]);
    }

    public function resumeSale(HeldSale $heldSale)
    {
        $data = [
            'cart' => $heldSale->cart_data,
            'customer_id' => $heldSale->customer_id,
        ];

        $heldSale->delete();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function deleteHeldSale(HeldSale $heldSale)
    {
        $heldSale->delete();
        return response()->json(['success' => true, 'message' => 'Held sale deleted.']);
    }
}

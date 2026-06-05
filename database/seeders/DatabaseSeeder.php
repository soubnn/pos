<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users ────────────────────────────────────────────────
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => true,
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@pos.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'status' => true,
        ]);

        User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@pos.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
            'status' => true,
        ]);

        // ── Settings ─────────────────────────────────────────────
        Setting::create([
            'company_name' => 'POS Store',
            'address' => '123 Main Street, Downtown, NY 10001',
            'phone' => '+1 (555) 123-4567',
            'tax_percentage' => 10.00,
            'currency' => '$',
            'receipt_footer' => 'Thank you for shopping with us! Visit again.',
        ]);

        // ── Categories ───────────────────────────────────────────
        $categories = [
            ['category_name' => 'Beverages', 'description' => 'Drinks, juices, water, sodas'],
            ['category_name' => 'Snacks', 'description' => 'Chips, crackers, cookies, candy'],
            ['category_name' => 'Dairy', 'description' => 'Milk, cheese, yogurt, butter'],
            ['category_name' => 'Bakery', 'description' => 'Bread, cakes, pastries, rolls'],
            ['category_name' => 'Fresh Produce', 'description' => 'Fruits, vegetables, herbs'],
        ];
        foreach ($categories as $cat) { Category::create($cat); }

        // ── Products ─────────────────────────────────────────────
        $products = [
            // Beverages
            ['category_id' => 1, 'product_name' => 'Coca Cola 330ml', 'price' => 1.50, 'purchase_price' => 0.80, 'stock' => 100],
            ['category_id' => 1, 'product_name' => 'Pepsi 330ml', 'price' => 1.50, 'purchase_price' => 0.75, 'stock' => 85],
            ['category_id' => 1, 'product_name' => 'Orange Juice 1L', 'price' => 3.99, 'purchase_price' => 2.50, 'stock' => 40],
            ['category_id' => 1, 'product_name' => 'Mineral Water 500ml', 'price' => 0.99, 'purchase_price' => 0.30, 'stock' => 200],
            ['category_id' => 1, 'product_name' => 'Red Bull Energy Drink', 'price' => 2.99, 'purchase_price' => 1.80, 'stock' => 60],
            ['category_id' => 1, 'product_name' => 'Green Tea 250ml', 'price' => 1.99, 'purchase_price' => 1.00, 'stock' => 45],
            // Snacks
            ['category_id' => 2, 'product_name' => 'Lays Classic Chips', 'price' => 2.49, 'purchase_price' => 1.40, 'stock' => 75],
            ['category_id' => 2, 'product_name' => 'Doritos Nacho Cheese', 'price' => 3.29, 'purchase_price' => 2.00, 'stock' => 50],
            ['category_id' => 2, 'product_name' => 'Oreo Cookies', 'price' => 2.99, 'purchase_price' => 1.80, 'stock' => 65],
            ['category_id' => 2, 'product_name' => 'Snickers Bar', 'price' => 1.29, 'purchase_price' => 0.70, 'stock' => 120],
            ['category_id' => 2, 'product_name' => 'Pringles Original', 'price' => 2.79, 'purchase_price' => 1.60, 'stock' => 55],
            ['category_id' => 2, 'product_name' => 'Trail Mix Nuts', 'price' => 4.99, 'purchase_price' => 3.20, 'stock' => 8],
            // Dairy
            ['category_id' => 3, 'product_name' => 'Whole Milk 1L', 'price' => 2.49, 'purchase_price' => 1.60, 'stock' => 30],
            ['category_id' => 3, 'product_name' => 'Cheddar Cheese 200g', 'price' => 3.99, 'purchase_price' => 2.50, 'stock' => 25],
            ['category_id' => 3, 'product_name' => 'Greek Yogurt 500g', 'price' => 4.49, 'purchase_price' => 2.80, 'stock' => 5],
            ['category_id' => 3, 'product_name' => 'Butter 250g', 'price' => 3.29, 'purchase_price' => 2.00, 'stock' => 20],
            ['category_id' => 3, 'product_name' => 'Cream Cheese 150g', 'price' => 2.99, 'purchase_price' => 1.80, 'stock' => 35],
            // Bakery
            ['category_id' => 4, 'product_name' => 'White Bread Loaf', 'price' => 2.29, 'purchase_price' => 1.20, 'stock' => 40],
            ['category_id' => 4, 'product_name' => 'Chocolate Muffin', 'price' => 1.99, 'purchase_price' => 0.90, 'stock' => 30],
            ['category_id' => 4, 'product_name' => 'Croissant', 'price' => 2.49, 'purchase_price' => 1.30, 'stock' => 25],
            ['category_id' => 4, 'product_name' => 'Bagel Plain', 'price' => 1.49, 'purchase_price' => 0.70, 'stock' => 45],
            ['category_id' => 4, 'product_name' => 'Birthday Cake 8inch', 'price' => 24.99, 'purchase_price' => 15.00, 'stock' => 3],
            // Fresh Produce
            ['category_id' => 5, 'product_name' => 'Bananas 1kg', 'price' => 1.29, 'purchase_price' => 0.60, 'stock' => 50],
            ['category_id' => 5, 'product_name' => 'Apples Red 1kg', 'price' => 2.99, 'purchase_price' => 1.80, 'stock' => 35],
            ['category_id' => 5, 'product_name' => 'Tomatoes 500g', 'price' => 1.99, 'purchase_price' => 1.00, 'stock' => 40],
            ['category_id' => 5, 'product_name' => 'Lettuce Head', 'price' => 1.49, 'purchase_price' => 0.70, 'stock' => 0],
            ['category_id' => 5, 'product_name' => 'Avocados 3pcs', 'price' => 4.99, 'purchase_price' => 3.00, 'stock' => 15],
            ['category_id' => 5, 'product_name' => 'Strawberries 250g', 'price' => 3.99, 'purchase_price' => 2.50, 'stock' => 20],
            ['category_id' => 5, 'product_name' => 'Carrots 500g', 'price' => 1.49, 'purchase_price' => 0.70, 'stock' => 30],
            ['category_id' => 5, 'product_name' => 'Fresh Basil Bunch', 'price' => 1.99, 'purchase_price' => 0.80, 'stock' => 10],
        ];

        $counter = 1;
        foreach ($products as $pData) {
            $pData['sku'] = 'SKU-' . str_pad($counter, 5, '0', STR_PAD_LEFT);
            $pData['barcode'] = str_pad($counter, 13, '0', STR_PAD_LEFT);
            $pData['status'] = true;
            Product::create($pData);
            $counter++;
        }

        // ── Customers ────────────────────────────────────────────
        $customers = [
            ['customer_name' => 'John Smith', 'phone' => '+1-555-0101', 'email' => 'john@email.com', 'address' => '456 Oak Ave'],
            ['customer_name' => 'Sarah Johnson', 'phone' => '+1-555-0102', 'email' => 'sarah@email.com', 'address' => '789 Pine St'],
            ['customer_name' => 'Mike Williams', 'phone' => '+1-555-0103', 'email' => 'mike@email.com', 'address' => '321 Elm Dr'],
            ['customer_name' => 'Emily Brown', 'phone' => '+1-555-0104', 'email' => 'emily@email.com', 'address' => '654 Maple Ln'],
            ['customer_name' => 'David Lee', 'phone' => '+1-555-0105', 'email' => 'david@email.com', 'address' => '987 Cedar Rd'],
            ['customer_name' => 'Lisa Anderson', 'phone' => '+1-555-0106', 'email' => 'lisa@email.com', 'address' => '147 Birch Way'],
            ['customer_name' => 'Robert Taylor', 'phone' => '+1-555-0107', 'email' => 'robert@email.com', 'address' => '258 Walnut Ct'],
            ['customer_name' => 'Jennifer Davis', 'phone' => '+1-555-0108', 'email' => 'jennifer@email.com', 'address' => '369 Spruce Blvd'],
            ['customer_name' => 'Chris Martin', 'phone' => '+1-555-0109', 'email' => 'chris@email.com', 'address' => '741 Willow Pl'],
            ['customer_name' => 'Amanda Wilson', 'phone' => '+1-555-0110', 'email' => 'amanda@email.com', 'address' => '852 Ash St'],
        ];
        foreach ($customers as $c) { Customer::create($c); }

        // ── Suppliers ────────────────────────────────────────────
        $suppliers = [
            ['supplier_name' => 'Fresh Foods Wholesale', 'phone' => '+1-555-2001', 'email' => 'orders@freshfoods.com', 'address' => '100 Market District'],
            ['supplier_name' => 'Metro Beverages Inc', 'phone' => '+1-555-2002', 'email' => 'sales@metrobev.com', 'address' => '200 Industrial Park'],
            ['supplier_name' => 'Bakery Supplies Co', 'phone' => '+1-555-2003', 'email' => 'info@bakerysupplies.com', 'address' => '300 Commerce St'],
            ['supplier_name' => 'Dairy Direct Ltd', 'phone' => '+1-555-2004', 'email' => 'contact@dairydirect.com', 'address' => '400 Farm Road'],
            ['supplier_name' => 'Snack Master Distribution', 'phone' => '+1-555-2005', 'email' => 'orders@snackmaster.com', 'address' => '500 Warehouse Blvd'],
        ];
        foreach ($suppliers as $s) { Supplier::create($s); }

        // ── Sample Sales ─────────────────────────────────────────
        $admin = User::where('role', 'admin')->first();
        $allProducts = Product::all();

        for ($i = 0; $i < 20; $i++) {
            $randomProducts = $allProducts->random(rand(1, 5));
            $subtotal = 0;
            $items = [];

            foreach ($randomProducts as $product) {
                $qty = rand(1, 3);
                $total = $product->price * $qty;
                $subtotal += $total;
                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $product->price,
                    'total' => $total,
                ];
            }

            $discount = rand(0, 1) ? rand(1, 5) : 0;
            $taxableAmount = $subtotal - $discount;
            $tax = $taxableAmount * 0.10;
            $grandTotal = $taxableAmount + $tax;

            $sale = Sale::create([
                'invoice_number' => 'INV-' . now()->subDays(rand(0, 30))->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'customer_id' => rand(0, 1) ? rand(1, 10) : null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'grand_total' => $grandTotal,
                'payment_method' => ['cash', 'card', 'upi', 'bank_transfer'][rand(0, 3)],
                'payment_status' => 'paid',
                'created_by' => $admin->id,
                'created_at' => now()->subDays(rand(0, 30))->subHours(rand(0, 12)),
            ]);

            foreach ($items as $item) {
                $item['sale_id'] = $sale->id;
                SaleItem::create($item);
            }
        }

        // ── Sample Expenses ──────────────────────────────────────
        $expenses = [
            ['title' => 'Store Rent', 'amount' => 2500.00, 'expense_date' => now()->startOfMonth()->toDateString(), 'note' => 'Monthly rent payment'],
            ['title' => 'Electricity Bill', 'amount' => 350.00, 'expense_date' => now()->subDays(5)->toDateString(), 'note' => 'Electric utility'],
            ['title' => 'Staff Salaries', 'amount' => 4500.00, 'expense_date' => now()->subDays(2)->toDateString(), 'note' => 'Monthly salary'],
            ['title' => 'Cleaning Supplies', 'amount' => 75.00, 'expense_date' => now()->subDays(10)->toDateString(), 'note' => 'Store cleaning'],
            ['title' => 'Internet Service', 'amount' => 89.00, 'expense_date' => now()->subDays(15)->toDateString(), 'note' => 'Monthly internet'],
        ];
        foreach ($expenses as $e) { \App\Models\Expense::create($e); }
    }
}

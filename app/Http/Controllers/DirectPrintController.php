<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Setting;
use Illuminate\Http\Request;

class DirectPrintController extends Controller
{
    /**
     * Print receipt directly to the default printer without browser preview.
     * Works on Windows using the 'print' command.
     */
    public function printReceipt(Sale $sale)
    {
        $sale->load(['customer', 'creator', 'items.product']);
        $settings = Setting::first();

        // Generate plain text receipt
        $receipt = $this->generateTextReceipt($sale, $settings);

        // Save to temp file
        $tempFile = storage_path('app/receipt_' . $sale->id . '.txt');
        file_put_contents($tempFile, $receipt);

        // Detect OS and print
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // Windows: use notepad /p for silent printing
            $command = 'start /b notepad /p "' . $tempFile . '"';
            pclose(popen($command, 'r'));
        } else {
            // Linux/Mac: use lp or lpr
            exec('lp "' . $tempFile . '" 2>&1', $output, $returnCode);
        }

        // Clean up temp file after a delay (async)
        // The file will be cleaned on next print or manually
        
        return response()->json([
            'success' => true,
            'message' => 'Receipt sent to printer!',
        ]);
    }

    /**
     * Generate a formatted plain text receipt (thermal printer friendly)
     */
    private function generateTextReceipt(Sale $sale, $settings): string
    {
        $width = 40; // Character width for 80mm thermal printer
        $line = str_repeat('-', $width);
        $doubleLine = str_repeat('=', $width);

        $r = [];

        // Header
        $r[] = $this->center($settings->company_name ?? 'POS STORE', $width);
        if ($settings->address) {
            // Split long address into lines
            $addrLines = wordwrap($settings->address, $width, "\n", true);
            foreach (explode("\n", $addrLines) as $addrLine) {
                $r[] = $this->center(trim($addrLine), $width);
            }
        }
        if ($settings->phone) {
            $r[] = $this->center('Tel: ' . $settings->phone, $width);
        }
        $r[] = $doubleLine;

        // Invoice info
        $r[] = $this->leftRight('Invoice:', $sale->invoice_number, $width);
        $r[] = $this->leftRight('Date:', $sale->created_at->format('d/m/Y H:i'), $width);
        $r[] = $this->leftRight('Cashier:', $sale->creator->name ?? 'N/A', $width);
        if ($sale->customer) {
            $r[] = $this->leftRight('Customer:', $sale->customer->customer_name, $width);
        }
        $r[] = $line;

        // Column headers
        $r[] = sprintf('%-20s %5s %6s %6s', 'Item', 'Qty', 'Price', 'Total');
        $r[] = $line;

        // Items
        foreach ($sale->items as $item) {
            $name = $item->product->product_name ?? 'N/A';
            if (strlen($name) > 20) {
                $r[] = $name; // Full name on its own line
                $r[] = sprintf('%20s %5d %6s %6s',
                    '',
                    $item->quantity,
                    number_format($item->unit_price, 2),
                    number_format($item->total, 2)
                );
            } else {
                $r[] = sprintf('%-20s %5d %6s %6s',
                    $name,
                    $item->quantity,
                    number_format($item->unit_price, 2),
                    number_format($item->total, 2)
                );
            }
        }

        $r[] = $line;

        // Totals
        $r[] = $this->leftRight('Subtotal:', '$' . number_format($sale->subtotal, 2), $width);
        if ($sale->discount > 0) {
            $r[] = $this->leftRight('Discount:', '-$' . number_format($sale->discount, 2), $width);
        }
        if ($sale->tax > 0) {
            $r[] = $this->leftRight('Tax:', '$' . number_format($sale->tax, 2), $width);
        }
        $r[] = $doubleLine;
        $r[] = $this->leftRight('GRAND TOTAL:', '$' . number_format($sale->grand_total, 2), $width);
        $r[] = $doubleLine;

        // Payment method
        $paymentMethod = ucfirst(str_replace('_', ' ', $sale->payment_method));
        $r[] = $this->center('Payment: ' . $paymentMethod, $width);
        $r[] = '';

        // Footer
        $r[] = $line;
        $footer = $settings->receipt_footer ?? 'Thank you for shopping with us!';
        $footerLines = wordwrap($footer, $width, "\n", true);
        foreach (explode("\n", $footerLines) as $fLine) {
            $r[] = $this->center(trim($fLine), $width);
        }
        $r[] = $this->center('*** Have a great day! ***', $width);
        $r[] = '';
        $r[] = '';
        $r[] = ''; // Extra lines for paper cut

        return implode("\n", $r);
    }

    /**
     * Center text within a given width
     */
    private function center(string $text, int $width): string
    {
        $padding = max(0, ($width - mb_strlen($text)) / 2);
        return str_repeat(' ', (int) $padding) . $text;
    }

    /**
     * Left-right aligned text
     */
    private function leftRight(string $left, string $right, int $width): string
    {
        $space = max(1, $width - mb_strlen($left) - mb_strlen($right));
        return $left . str_repeat(' ', $space) . $right;
    }
}

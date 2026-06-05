<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Receipt {{ $sale->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; background: #f0f0f0; }
        .receipt-wrapper { display: flex; justify-content: center; padding: 20px; }
        .receipt { width: 80mm; background: white; padding: 10mm 5mm; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .receipt.r58 { width: 58mm; font-size: 11px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-bottom: 1px dashed #000; margin: 5px 0; }
        .row { display: flex; justify-content: space-between; }
        .item-row { margin: 3px 0; }
        .total-row { font-size: 16px; font-weight: bold; margin: 5px 0; }
        .footer { text-align: center; font-size: 10px; margin-top: 10px; }
        .no-print { text-align: center; margin-bottom: 15px; }
        .no-print button, .no-print a { padding: 8px 16px; margin: 0 4px; border: none; border-radius: 4px; cursor: pointer; font-size: 13px; text-decoration: none; display: inline-block; }
        .no-print .btn-print { background: #10B981; color: white; }
        .no-print .btn-58 { background: #3B82F6; color: white; }
        .no-print .btn-back { background: #6B7280; color: white; }
        @media print {
            body { background: white; }
            .no-print { display: none; }
            .receipt-wrapper { padding: 0; }
            .receipt { box-shadow: none; margin: 0; }
            @page { margin: 0; size: 80mm auto; }
        }
    </style>
</head>
<body>
<div class="no-print" style="padding-top: 20px;">
    <button class="btn-print" onclick="directPrint()" style="background: #8B5CF6; color: white;">🖨️ Direct Print (No Preview)</button>
    <button class="btn-print" onclick="window.print()">🖨️ Print (Preview)</button>
    <button class="btn-58" onclick="document.querySelector('.receipt').classList.toggle('r58')">Toggle 58mm</button>
    <a class="btn-back" href="{{ route('sales.index') }}">← Back</a>
    <span id="printStatus" style="display:none; margin-left:10px; color:#10B981; font-weight:bold;">✓ Sent to printer!</span>
</div>
<script>
    async function directPrint() {
        const statusEl = document.getElementById('printStatus');
        try {
            const res = await fetch('{{ route("sales.direct-print", $sale->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            });
            const data = await res.json();
            if (data.success) {
                statusEl.style.display = 'inline';
                statusEl.textContent = '✓ Sent to printer!';
                statusEl.style.color = '#10B981';
                setTimeout(() => { statusEl.style.display = 'none'; }, 3000);
            } else {
                statusEl.style.display = 'inline';
                statusEl.textContent = '✗ Print failed';
                statusEl.style.color = '#EF4444';
            }
        } catch (err) {
            alert('Print error: ' + err.message);
        }
    }
</script>
<div class="receipt-wrapper">
    <div class="receipt" id="receipt">
        <div class="center bold" style="font-size:16px;">{{ $settings->company_name ?? 'POS STORE' }}</div>
        <div class="center" style="font-size:10px;">{{ $settings->address ?? '' }}</div>
        <div class="center" style="font-size:10px;">Tel: {{ $settings->phone ?? '' }}</div>
        <div class="divider"></div>
        <div class="row"><span>Invoice:</span><span class="bold">{{ $sale->invoice_number }}</span></div>
        <div class="row"><span>Date:</span><span>{{ $sale->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="row"><span>Cashier:</span><span>{{ $sale->creator->name }}</span></div>
        @if($sale->customer)<div class="row"><span>Customer:</span><span>{{ $sale->customer->customer_name }}</span></div>@endif
        <div class="divider"></div>
        @foreach($sale->items as $item)
        <div class="item-row">
            <div>{{ $item->product->product_name ?? 'N/A' }}</div>
            <div class="row"><span>{{ $item->quantity }} x ${{ number_format($item->unit_price,2) }}</span><span>${{ number_format($item->total,2) }}</span></div>
        </div>
        @endforeach
        <div class="divider"></div>
        <div class="row"><span>Subtotal:</span><span>${{ number_format($sale->subtotal,2) }}</span></div>
        @if($sale->discount > 0)<div class="row"><span>Discount:</span><span>-${{ number_format($sale->discount,2) }}</span></div>@endif
        @if($sale->tax > 0)<div class="row"><span>Tax:</span><span>${{ number_format($sale->tax,2) }}</span></div>@endif
        <div class="divider"></div>
        <div class="center total-row">${{ number_format($sale->grand_total,2) }}</div>
        <div class="center" style="font-size:11px;">Payment: {{ ucfirst(str_replace('_',' ',$sale->payment_method)) }}</div>
        <div class="divider"></div>
        <div class="footer">
            {{ $settings->receipt_footer ?? 'Thank you for shopping with us!' }}
            <br>*** Have a great day! ***
        </div>
    </div>
</div>
<script>
    // Auto-print on load (uncomment window.print for auto behavior)
    window.addEventListener('load', function() {
        // Check if opened for auto-print (via URL param or from POS)
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('autoprint') === '1') {
            setTimeout(function() {
                window.print();
            }, 300);
            // Close window after print dialog closes
            window.addEventListener('afterprint', function() {
                window.close();
            });
        }
    });
</script>
</body></html>

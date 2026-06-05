<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS Terminal - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="pos-container">
        {{-- LEFT PANEL: Products --}}
        <div class="pos-left">
            <div class="pos-header">
                <h4><i class="bi bi-display me-2"></i>POS Terminal</h4>
                <div class="d-flex align-items-center gap-2">
                    <span class="small opacity-75"><i class="bi bi-clock me-1"></i><span id="posTime"></span></span>
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            {{-- Search --}}
            <div class="pos-search">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="productSearch"
                           placeholder="Search products or scan barcode..." autofocus>
                    <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            {{-- Categories --}}
            <div class="pos-categories" id="categoryFilters">
                <button class="pos-cat-btn active" data-category="">All</button>
                @foreach($categories as $cat)
                    <button class="pos-cat-btn" data-category="{{ $cat->id }}">{{ $cat->category_name }}</button>
                @endforeach
            </div>

            {{-- Products Grid --}}
            <div class="pos-products" id="productsGrid">
                <div class="empty-state" style="grid-column: 1/-1;">
                    <i class="bi bi-box-seam"></i>
                    <p>Loading products...</p>
                </div>
            </div>
        </div>

        {{-- RIGHT PANEL: Cart --}}
        <div class="pos-right">
            <div class="pos-cart-header">
                <h5><i class="bi bi-cart3 me-2"></i>Shopping Cart</h5>
                <span class="badge bg-light text-dark" id="cartCount">0 items</span>
            </div>

            {{-- Customer Selection --}}
            <div class="pos-cart-customer">
                <select class="form-select form-select-sm" id="customerSelect">
                    <option value="">Walk-in Customer</option>
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}">{{ $cust->customer_name }} {{ $cust->phone ? '- '.$cust->phone : '' }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Cart Items --}}
            <div class="pos-cart-items" id="cartItems">
                <div class="empty-state">
                    <i class="bi bi-cart-x"></i>
                    <p>Cart is empty</p>
                    <small class="text-muted">Click products to add them</small>
                </div>
            </div>

            {{-- Cart Summary --}}
            <div class="pos-cart-summary">
                <div class="pos-summary-row">
                    <span>Subtotal</span>
                    <span id="subtotalDisplay">$0.00</span>
                </div>
                <div class="pos-summary-row">
                    <span>
                        Discount
                        <input type="number" class="form-control form-control-sm d-inline-block ms-1" id="discountInput"
                               value="0" min="0" step="0.01" style="width: 80px;">
                    </span>
                    <span id="discountDisplay">-$0.00</span>
                </div>
                <div class="pos-summary-row">
                    <span>Tax ({{ $taxPercentage }}%)</span>
                    <span id="taxDisplay">$0.00</span>
                </div>
                <div class="pos-summary-row total">
                    <span>Grand Total</span>
                    <span id="grandTotalDisplay">$0.00</span>
                </div>
            </div>

            {{-- Payment Method --}}
            <div class="px-3 pb-2 pt-2 border-top">
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-secondary flex-fill payment-btn active" data-method="cash">
                        <i class="bi bi-cash"></i> Cash
                    </button>
                    <button class="btn btn-sm btn-outline-secondary flex-fill payment-btn" data-method="card">
                        <i class="bi bi-credit-card"></i> Card
                    </button>
                    <button class="btn btn-sm btn-outline-secondary flex-fill payment-btn" data-method="upi">
                        <i class="bi bi-phone"></i> UPI
                    </button>
                    <button class="btn btn-sm btn-outline-secondary flex-fill payment-btn" data-method="bank_transfer">
                        <i class="bi bi-bank"></i> Bank
                    </button>
                </div>
            </div>

            {{-- Actions --}}
            <div class="pos-cart-actions">
                <button class="btn btn-warning" onclick="holdSale()">
                    <i class="bi bi-pause-circle"></i> Hold
                </button>
                <button class="btn btn-outline-secondary" onclick="clearCart()">
                    <i class="bi bi-trash3"></i> Clear
                </button>
                <button class="btn btn-pay" onclick="processSale()">
                    <i class="bi bi-check-circle-fill me-2"></i> PAY NOW
                </button>
            </div>
        </div>
    </div>

    {{-- Held Sales Modal --}}
    <div class="modal fade" id="heldSalesModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pause-circle me-2"></i>Held Sales</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="heldSalesList">
                    @forelse($heldSales as $held)
                        <div class="held-sale-item" data-id="{{ $held->id }}">
                            <div>
                                <strong>{{ $held->reference }}</strong>
                                <br><small class="text-muted">{{ $held->customer->customer_name ?? 'Walk-in' }} · {{ $held->created_at->format('M d, H:i') }}</small>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-success" onclick="resumeSale({{ $held->id }})">
                                    <i class="bi bi-play-fill"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteHeldSale({{ $held->id }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3">No held sales</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Success Modal --}}
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content text-center p-4">
                <div style="font-size: 60px; color: var(--success);"><i class="bi bi-check-circle-fill"></i></div>
                <h4 class="fw-bold mt-2">Sale Complete!</h4>
                <p class="text-muted mb-3" id="successInvoice"></p>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <button class="btn btn-sm btn-primary" id="directPrintBtn" onclick="autoPrintReceipt(this.dataset.saleId)">
                        <i class="bi bi-printer"></i> Print
                    </button>
                    <a href="#" id="receiptLink" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i> View Receipt
                    </a>
                    <a href="#" id="invoiceLink" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-file-text"></i> Invoice
                    </a>
                    <button class="btn btn-sm btn-success" data-bs-dismiss="modal">
                        <i class="bi bi-plus"></i> New Sale
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ── State ────────────────────────────────────────────────
        let cart = [];
        let products = [];
        let selectedCategory = '';
        let selectedPayment = 'cash';
        const taxPercentage = {{ $taxPercentage }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // ── Init ─────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', () => {
            loadProducts();
            updateClock();
            setInterval(updateClock, 1000);

            // Barcode scanner listener (fast input)
            let barcodeBuffer = '';
            let barcodeTimeout;
            document.getElementById('productSearch').addEventListener('input', function(e) {
                clearTimeout(barcodeTimeout);
                barcodeTimeout = setTimeout(() => {
                    searchProducts(this.value);
                }, 300);
            });

            // Category filter
            document.querySelectorAll('.pos-cat-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.pos-cat-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    selectedCategory = this.dataset.category;
                    loadProducts();
                });
            });

            // Payment method
            document.querySelectorAll('.payment-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.payment-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    selectedPayment = this.dataset.method;
                });
            });

            // Discount change
            document.getElementById('discountInput').addEventListener('input', updateTotals);

            // Keyboard shortcuts
            document.addEventListener('keydown', (e) => {
                if (e.key === 'F2') { e.preventDefault(); document.getElementById('productSearch').focus(); }
                if (e.key === 'F9') { e.preventDefault(); processSale(); }
                if (e.key === 'F4') { e.preventDefault(); holdSale(); }
                if (e.key === 'Escape') clearCart();
            });
        });

        function updateClock() {
            const el = document.getElementById('posTime');
            if (el) el.textContent = new Date().toLocaleTimeString();
        }

        // ── Products ─────────────────────────────────────────────
        async function loadProducts() {
            const search = document.getElementById('productSearch').value;
            let url = '{{ route("pos.products") }}?';
            if (search) url += `search=${encodeURIComponent(search)}&`;
            if (selectedCategory) url += `category_id=${selectedCategory}`;

            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            products = await res.json();
            renderProducts();
        }

        function searchProducts(term) {
            loadProducts();
        }

        function clearSearch() {
            document.getElementById('productSearch').value = '';
            loadProducts();
        }

        function renderProducts() {
            const grid = document.getElementById('productsGrid');
            if (products.length === 0) {
                grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><i class="bi bi-search"></i><p>No products found</p></div>`;
                return;
            }

            grid.innerHTML = products.map(p => `
                <div class="pos-product-card" onclick="addToCart(${p.id})">
                    ${p.image
                        ? `<img src="/storage/${p.image}" alt="${p.product_name}">`
                        : `<div class="product-icon"><i class="bi bi-box"></i></div>`
                    }
                    <div class="name">${p.product_name}</div>
                    <div class="price">$${parseFloat(p.price).toFixed(2)}</div>
                    <span class="stock-badge ${p.stock <= 10 ? 'low' : ''}">${p.stock}</span>
                </div>
            `).join('');
        }

        // ── Cart ─────────────────────────────────────────────────
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;

            const existingIndex = cart.findIndex(item => item.product_id === productId);
            if (existingIndex !== -1) {
                if (cart[existingIndex].quantity >= product.stock) {
                    alert('Insufficient stock!');
                    return;
                }
                cart[existingIndex].quantity++;
            } else {
                cart.push({
                    product_id: product.id,
                    product_name: product.product_name,
                    unit_price: parseFloat(product.price),
                    quantity: 1,
                    stock: product.stock,
                });
            }
            renderCart();
        }

        function updateQuantity(index, change) {
            if (change === 0) {
                // Direct input
                const input = document.querySelector(`[data-qty-index="${index}"]`);
                const newQty = parseInt(input.value);
                if (newQty <= 0) { cart.splice(index, 1); }
                else if (newQty > cart[index].stock) { alert('Insufficient stock!'); input.value = cart[index].quantity; return; }
                else { cart[index].quantity = newQty; }
            } else {
                const newQty = cart[index].quantity + change;
                if (newQty <= 0) { cart.splice(index, 1); }
                else if (newQty > cart[index].stock) { alert('Insufficient stock!'); return; }
                else { cart[index].quantity = newQty; }
            }
            renderCart();
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            renderCart();
        }

        function clearCart() {
            cart = [];
            document.getElementById('discountInput').value = 0;
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cartItems');
            const countBadge = document.getElementById('cartCount');

            if (cart.length === 0) {
                container.innerHTML = `<div class="empty-state"><i class="bi bi-cart-x"></i><p>Cart is empty</p><small class="text-muted">Click products to add them</small></div>`;
                countBadge.textContent = '0 items';
                updateTotals();
                return;
            }

            countBadge.textContent = `${cart.reduce((sum, i) => sum + i.quantity, 0)} items`;

            container.innerHTML = cart.map((item, index) => `
                <div class="pos-cart-item fade-in-up">
                    <div class="item-info">
                        <div class="item-name">${item.product_name}</div>
                        <div class="item-price">$${item.unit_price.toFixed(2)} each</div>
                    </div>
                    <div class="qty-control">
                        <button class="qty-btn" onclick="updateQuantity(${index}, -1)">−</button>
                        <input type="number" class="qty-value" value="${item.quantity}" min="1"
                               data-qty-index="${index}" onchange="updateQuantity(${index}, 0)">
                        <button class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
                    </div>
                    <div class="item-total">$${(item.unit_price * item.quantity).toFixed(2)}</div>
                    <span class="remove-btn" onclick="removeFromCart(${index})"><i class="bi bi-x-circle-fill"></i></span>
                </div>
            `).join('');

            updateTotals();
        }

        function updateTotals() {
            const subtotal = cart.reduce((sum, item) => sum + (item.unit_price * item.quantity), 0);
            const discount = parseFloat(document.getElementById('discountInput').value) || 0;
            const taxableAmount = subtotal - discount;
            const tax = taxableAmount > 0 ? taxableAmount * (taxPercentage / 100) : 0;
            const grandTotal = taxableAmount + tax;

            document.getElementById('subtotalDisplay').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('discountDisplay').textContent = `-$${discount.toFixed(2)}`;
            document.getElementById('taxDisplay').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('grandTotalDisplay').textContent = `$${grandTotal.toFixed(2)}`;
        }

        // ── Sale Processing ──────────────────────────────────────
        async function processSale() {
            if (cart.length === 0) { alert('Cart is empty!'); return; }

            const discount = parseFloat(document.getElementById('discountInput').value) || 0;
            const customerId = document.getElementById('customerSelect').value || null;

            try {
                const res = await fetch('{{ route("pos.sale") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        cart: cart.map(i => ({ product_id: i.product_id, quantity: i.quantity, unit_price: i.unit_price })),
                        customer_id: customerId,
                        discount: discount,
                        payment_method: selectedPayment,
                    }),
                });

                const data = await res.json();
                if (data.success) {
                    document.getElementById('successInvoice').textContent = data.invoice_number;
                    document.getElementById('receiptLink').href = `/sales/${data.sale_id}/receipt`;
                    document.getElementById('invoiceLink').href = `/sales/${data.sale_id}/invoice`;
                    document.getElementById('directPrintBtn').dataset.saleId = data.sale_id;
                    new bootstrap.Modal(document.getElementById('successModal')).show();
                    clearCart();
                    loadProducts(); // Refresh stock

                    // Auto-print receipt directly to printer (no browser preview)
                    autoPrintReceipt(data.sale_id);
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (err) {
                alert('Network error. Please try again.');
                console.error(err);
            }
        }

        // ── Hold / Resume ────────────────────────────────────────
        async function holdSale() {
            if (cart.length === 0) { alert('Cart is empty!'); return; }

            const customerId = document.getElementById('customerSelect').value || null;
            const reference = prompt('Enter a reference (optional):', `Hold #${Date.now().toString().slice(-4)}`);

            const res = await fetch('{{ route("pos.hold") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ cart, customer_id: customerId, reference }),
            });

            const data = await res.json();
            if (data.success) {
                clearCart();
                alert('Sale held successfully!');
                location.reload();
            }
        }

        async function resumeSale(id) {
            const res = await fetch(`/pos/resume/${id}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (data.success) {
                cart = data.data.cart;
                if (data.data.customer_id) {
                    document.getElementById('customerSelect').value = data.data.customer_id;
                }
                renderCart();
                bootstrap.Modal.getInstance(document.getElementById('heldSalesModal')).hide();
                location.reload();
            }
        }

        async function deleteHeldSale(id) {
            if (!confirm('Delete this held sale?')) return;
            await fetch(`/pos/held/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            });
            location.reload();
        }

        // ── Auto Print Receipt (Direct - No Preview) ─────────────
        async function autoPrintReceipt(saleId) {
            try {
                const res = await fetch(`/sales/${saleId}/direct-print`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                const data = await res.json();
                if (!data.success) {
                    console.error('Direct print failed:', data.message);
                }
            } catch (err) {
                console.error('Print error:', err);
            }
        }
    </script>
</body>
</html>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="bi bi-cart-check-fill"></i>
        </div>
        <div class="sidebar-brand-text">
            SnapSale
            <small>Point of Sale</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section">Main</div>

        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        @if(auth()->user()->hasRole('admin', 'cashier'))
        <a href="{{ route('pos.index') }}" class="sidebar-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
            <i class="bi bi-display"></i>
            <span>POS Terminal</span>
        </a>
        @endif

        <div class="sidebar-section">Management</div>

        @if(auth()->user()->hasRole('admin', 'manager'))
        <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i>
            <span>Products</span>
        </a>

        <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags-fill"></i>
            <span>Categories</span>
        </a>
        @endif

        @if(auth()->user()->hasRole('admin', 'cashier', 'manager'))
        <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Customers</span>
        </a>
        @endif

        @if(auth()->user()->hasRole('admin', 'manager'))
        <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i>
            <span>Suppliers</span>
        </a>
        @endif

        <div class="sidebar-section">Operations</div>

        <a href="{{ route('sales.index') }}" class="sidebar-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff"></i>
            <span>Sales</span>
        </a>

        @if(auth()->user()->hasRole('admin', 'manager'))
        <a href="{{ route('purchases.index') }}" class="sidebar-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
            <i class="bi bi-bag-plus-fill"></i>
            <span>Purchases</span>
        </a>

        <a href="{{ route('inventory.index') }}" class="sidebar-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-data-fill"></i>
            <span>Inventory</span>
        </a>

        <a href="{{ route('expenses.index') }}" class="sidebar-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i>
            <span>Expenses</span>
        </a>

        <div class="sidebar-section">Reports</div>

        <a href="{{ route('reports.sales') }}" class="sidebar-link {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Sales Report</span>
        </a>

        <a href="{{ route('reports.products') }}" class="sidebar-link {{ request()->routeIs('reports.products') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i>
            <span>Product Report</span>
        </a>

        <a href="{{ route('reports.inventory') }}" class="sidebar-link {{ request()->routeIs('reports.inventory') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i>
            <span>Inventory Report</span>
        </a>

        <a href="{{ route('reports.expenses') }}" class="sidebar-link {{ request()->routeIs('reports.expenses') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i>
            <span>Expense Report</span>
        </a>

        <a href="{{ route('reports.profit-loss') }}" class="sidebar-link {{ request()->routeIs('reports.profit-loss') ? 'active' : '' }}">
            <i class="bi bi-piggy-bank-fill"></i>
            <span>Profit &amp; Loss</span>
        </a>
        @endif

        @if(auth()->user()->isAdmin())
        <div class="sidebar-section">System</div>

        <a href="{{ route('settings.index') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear-fill"></i>
            <span>Settings</span>
        </a>
        @endif
    </nav>
</aside>

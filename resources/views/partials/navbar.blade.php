<!-- Main Navbar -->
<nav class="main-navbar">
    <div class="navbar-left">
        <button class="navbar-toggler" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <h5 class="navbar-title mb-0">@yield('title', 'Dashboard')</h5>
    </div>
    <div class="navbar-right">
        {{-- Notification Bell --}}
        @if(auth()->user()->hasRole('admin', 'manager'))
        @php
            $lowStockCount = \App\Models\Product::lowStock(10)->count();
        @endphp
        <div class="notification-bell" title="Low Stock Alerts" data-bs-toggle="dropdown">
            <i class="bi bi-bell-fill"></i>
            @if($lowStockCount > 0)
                <span class="notification-badge">{{ $lowStockCount > 9 ? '9+' : $lowStockCount }}</span>
            @endif
        </div>
        <div class="dropdown-menu dropdown-menu-end p-3" style="width: 300px; border-radius: var(--radius-lg);">
            <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle text-warning"></i> Low Stock Alerts</h6>
            @php $lowProducts = \App\Models\Product::lowStock(10)->take(5)->get(); @endphp
            @forelse($lowProducts as $lp)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="small fw-medium">{{ Str::limit($lp->product_name, 20) }}</span>
                    <span class="badge {{ $lp->stock <= 0 ? 'bg-danger' : 'bg-warning' }}">{{ $lp->stock }} left</span>
                </div>
            @empty
                <p class="small text-muted mb-0">No low stock items</p>
            @endforelse
            @if($lowStockCount > 5)
                <a href="{{ route('inventory.index', ['stock_status' => 'low']) }}" class="d-block text-center small mt-2 text-decoration-none" style="color: var(--primary);">View all ({{ $lowStockCount }})</a>
            @endif
        </div>
        @endif

        {{-- User Menu --}}
        <div class="dropdown">
            <div class="navbar-user" data-bs-toggle="dropdown">
                <div class="navbar-user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="navbar-user-info d-none d-md-block">
                    <div class="navbar-user-name">{{ auth()->user()->name }}</div>
                    <div class="navbar-user-role">{{ auth()->user()->role }}</div>
                </div>
                <i class="bi bi-chevron-down small text-muted d-none d-md-block"></i>
            </div>
            <div class="dropdown-menu dropdown-menu-end" style="border-radius: var(--radius-md);">
                <div class="px-3 py-2 border-bottom">
                    <div class="fw-bold">{{ auth()->user()->name }}</div>
                    <small class="text-muted text-capitalize">{{ auth()->user()->role }}</small>
                </div>
                <a class="dropdown-item py-2" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid me-2"></i> Dashboard
                </a>
                @if(auth()->user()->isAdmin())
                <a class="dropdown-item py-2" href="{{ route('settings.index') }}">
                    <i class="bi bi-gear me-2"></i> Settings
                </a>
                @endif
                <div class="dropdown-divider"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item py-2 text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

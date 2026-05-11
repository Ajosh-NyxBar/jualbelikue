<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') - Patisserie d'Artiste</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        {{-- Sidebar --}}
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">Patisserie d'Artiste</a>
                <span class="sidebar-subtitle">Admin Panel</span>
            </div>

            <ul class="sidebar-nav">
                <li class="sidebar-nav-label">Menu</li>

                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="nav-icon"><i data-lucide="layout-dashboard"></i></span>
                        Dashboard
                    </a>
                </li>

                <li class="sidebar-nav-label">Kelola</li>

                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i data-lucide="cake"></i></span>
                        Produk
                    </a>
                </li>

                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.pesanan.index') }}" class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i data-lucide="clipboard-list"></i></span>
                        Pesanan
                    </a>
                </li>

                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i data-lucide="trending-up"></i></span>
                        Laporan
                    </a>
                </li>

                <li class="sidebar-nav-label">Akun</li>

                <li class="sidebar-nav-item">
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <span class="nav-icon"><i data-lucide="log-out"></i></span>
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </aside>

        {{-- Main Content --}}
        <div class="admin-main">
            {{-- Top Bar --}}
            <div class="admin-topbar">
                <div style="display:flex;align-items:center;gap:12px;">
                    <button class="sidebar-toggle" onclick="toggleSidebar()"><i data-lucide="menu"></i></button>
                    <h2>@yield('page-title', 'Dashboard')</h2>
                </div>
                <div class="admin-topbar-actions">
                    <div class="admin-user">
                        <div class="admin-user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </div>

            {{-- Content --}}
            <div class="admin-content">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="alert alert-success"><i data-lucide="check" style="width:16px;height:16px;display:inline-block;vertical-align:middle;margin-right:6px;"></i>{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger"><i data-lucide="x" style="width:16px;height:16px;display:inline-block;vertical-align:middle;margin-right:6px;"></i>{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    alert.style.transition = 'all 0.3s ease';
                    setTimeout(() => alert.remove(), 300);
                }, 4000);
            });
        });
    </script>
    {{-- Custom Modal --}}
    <div class="custom-modal-overlay" id="customModal">
        <div class="custom-modal">
            <div class="custom-modal-icon" id="customModalIcon"></div>
            <h3 class="custom-modal-title" id="customModalTitle"></h3>
            <p class="custom-modal-message" id="customModalMessage"></p>
            <div class="custom-modal-actions" id="customModalActions">
                <button class="btn btn-primary custom-modal-btn" onclick="closeModal()">OK</button>
            </div>
        </div>
    </div>

    <script>
        var _confirmCallback = null;

        function showModal(title, message, type) {
            var iconMap = { error: 'alert-circle', success: 'check-circle', info: 'info' };
            var colorMap = { error: 'var(--color-danger)', success: 'var(--color-success)', info: 'var(--color-primary)' };
            var t = type || 'info';
            document.getElementById('customModalIcon').innerHTML = '<i data-lucide="' + (iconMap[t] || 'info') + '" style="width:36px;height:36px;color:' + (colorMap[t] || colorMap.info) + ';"></i>';
            document.getElementById('customModalTitle').textContent = title;
            document.getElementById('customModalMessage').textContent = message;
            document.getElementById('customModalActions').innerHTML = '<button class="btn btn-primary custom-modal-btn" onclick="closeModal()">OK</button>';
            document.getElementById('customModal').classList.add('active');
            _confirmCallback = null;
            lucide.createIcons();
        }

        function showConfirm(title, message, callback) {
            document.getElementById('customModalIcon').innerHTML = '<i data-lucide="alert-triangle" style="width:36px;height:36px;color:var(--color-warning);"></i>';
            document.getElementById('customModalTitle').textContent = title;
            document.getElementById('customModalMessage').textContent = message;
            document.getElementById('customModalActions').innerHTML =
                '<button class="btn btn-secondary custom-modal-btn" onclick="closeModal()">Batal</button>' +
                '<button class="btn btn-danger custom-modal-btn" onclick="_confirmCallback && _confirmCallback(); closeModal();">Hapus</button>';
            _confirmCallback = callback;
            document.getElementById('customModal').classList.add('active');
            lucide.createIcons();
        }

        function closeModal() {
            document.getElementById('customModal').classList.remove('active');
            _confirmCallback = null;
        }

        document.getElementById('customModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>

    @stack('scripts')
    <script>lucide.createIcons();</script>
</body>
</html>

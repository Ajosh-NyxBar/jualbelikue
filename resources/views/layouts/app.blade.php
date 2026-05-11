<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Patisserie d'Artiste - Handcrafted premium cakes and pastries. Pesan kue artisan berkualitas tinggi untuk momen spesial Anda.">
    <title>@yield('title', "Patisserie d'Artiste")</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand">Patisserie d'Artiste</a>

            <button class="navbar-toggle" onclick="toggleNav()" aria-label="Toggle navigation"><i data-lucide="menu"></i></button>

            <ul class="navbar-nav" id="navbarNav">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('produk.index') }}" class="{{ request()->routeIs('produk.*') || request()->routeIs('pesanan.*') ? 'active' : '' }}">Produk</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
            </ul>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="container mt-2">
            <div class="alert alert-success"><i data-lucide="check" style="width:16px;height:16px;display:inline-block;vertical-align:middle;margin-right:6px;"></i>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mt-2">
            <div class="alert alert-danger"><i data-lucide="x" style="width:16px;height:16px;display:inline-block;vertical-align:middle;margin-right:6px;"></i>{{ session('error') }}</div>
        </div>
    @endif

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container">
            <span class="footer-brand">Patisserie d'Artiste</span>
            <ul class="footer-links">
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
                <li><a href="#">Shipping Info</a></li>
            </ul>
        </div>
    </footer>

    <script>
        // Mobile nav toggle
        function toggleNav() {
            document.getElementById('navbarNav').classList.toggle('active');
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
            <div class="custom-modal-actions">
                <button class="btn btn-primary custom-modal-btn" onclick="closeModal()">OK</button>
            </div>
        </div>
    </div>

    <script>
        function showModal(title, message, type) {
            var iconMap = {
                error: 'alert-circle',
                success: 'check-circle',
                info: 'info'
            };
            var colorMap = {
                error: 'var(--color-danger)',
                success: 'var(--color-success)',
                info: 'var(--color-primary)'
            };
            var t = type || 'info';
            document.getElementById('customModalIcon').innerHTML = '<i data-lucide="' + (iconMap[t] || 'info') + '" style="width:36px;height:36px;color:' + (colorMap[t] || colorMap.info) + ';"></i>';
            document.getElementById('customModalTitle').textContent = title;
            document.getElementById('customModalMessage').textContent = message;
            document.getElementById('customModal').classList.add('active');
            lucide.createIcons();
        }
        function closeModal() {
            document.getElementById('customModal').classList.remove('active');
        }
        document.getElementById('customModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>

    @stack('scripts')
    <script>lucide.createIcons();</script>
</body>
</html>

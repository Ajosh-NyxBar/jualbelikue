<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Patisserie d'Artiste - Handcrafted premium cakes and pastries. Pesan kue artisan berkualitas tinggi untuk momen spesial Anda.">
    <title>@yield('title', "Patisserie d'Artiste")</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand">Patisserie d'Artiste</a>

            <button class="navbar-toggle" onclick="toggleNav()" aria-label="Toggle navigation">☰</button>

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
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mt-2">
            <div class="alert alert-danger">✕ {{ session('error') }}</div>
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
    @stack('scripts')
</body>
</html>

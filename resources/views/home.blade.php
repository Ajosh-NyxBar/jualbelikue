@extends('layouts.app')

@section('title', "Patisserie d'Artiste - Handcrafted Sweetness")

@section('content')
{{-- Hero Section --}}
<section class="hero">
    <div class="container">
        <div class="hero-banner">
            <div class="hero-content">
                <div class="hero-card">
                    <h1>Handcrafted Sweetness</h1>
                    <p>Experience the delicate balance of flavor and artistry in every bite. Our master pâtissiers create edible masterpieces for your most memorable moments.</p>
                    <a href="{{ route('produk.index') }}" class="btn btn-primary">Explore Collection</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Katalog Produk Section --}}
<section class="container" style="padding: 48px 24px;">
    <h2 class="section-title">Katalog Produk</h2>
    <p class="section-subtitle">Curated selections for your indulgence.</p>

    @if($produks->count() > 0)
        <div class="products-grid">
            @foreach($produks as $produk)
                <div class="product-card">
                    <a href="{{ route('produk.show', $produk) }}">
                        @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="product-card-img" loading="lazy">
                        @else
                            <div class="product-card-img" style="display:flex;align-items:center;justify-content:center;background:var(--color-bg-alt);color:var(--color-text-muted);"><i data-lucide="cake" style="width:40px;height:40px;"></i></div>
                        @endif
                    </a>
                    <div class="product-card-body">
                        <h3><a href="{{ route('produk.show', $produk) }}">{{ $produk->nama }}</a></h3>
                        <p>{{ Str::limit($produk->deskripsi, 100) }}</p>
                        <div class="product-card-footer">
                            <span class="product-price">{{ $produk->harga_formatted }}</span>
                            <a href="{{ route('pesanan.create', $produk) }}" class="btn btn-primary btn-sm">Pesan</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($produks->count() >= 6)
            <div class="text-center">
                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Lihat Semua Produk <i data-lucide="arrow-right" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-left:4px;"></i></a>
            </div>
        @endif
    @else
        <div class="empty-state">
            <div class="empty-state-icon"><i data-lucide="cake" style="width:48px;height:48px;"></i></div>
            <h3>Belum ada produk</h3>
            <p>Produk akan segera tersedia.</p>
        </div>
    @endif
</section>
@endsection

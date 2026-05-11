@extends('layouts.app')

@section('title', 'Katalog Produk - Patisserie d\'Artiste')

@section('content')
<div class="container" style="padding: 40px 24px 60px;">
    <h1 class="section-title">Katalog Produk</h1>
    <p class="section-subtitle">Temukan kue artisan berkualitas tinggi untuk setiap momen spesial.</p>

    {{-- Filter --}}
    <form method="GET" action="{{ route('produk.index') }}" style="display:flex;gap:12px;margin-bottom:32px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}" style="max-width:280px;">

        <select name="kategori" class="form-control" style="max-width:180px;" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ ucfirst($kat) }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary btn-sm">Cari</button>

        @if(request('search') || request('kategori'))
            <a href="{{ route('produk.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    {{-- Product Grid --}}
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

        {{-- Pagination --}}
        <div class="pagination-wrapper">
            {{ $produks->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon"><i data-lucide="search" style="width:48px;height:48px;"></i></div>
            <h3>Produk tidak ditemukan</h3>
            <p>Coba gunakan kata kunci lain atau reset filter.</p>
        </div>
    @endif
</div>
@endsection

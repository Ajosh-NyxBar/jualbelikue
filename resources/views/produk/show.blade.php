@extends('layouts.app')

@section('title', $produk->nama . ' - Patisserie d\'Artiste')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span>›</span>
        <a href="{{ route('produk.index') }}">Produk</a>
        <span>›</span>
        <span>{{ $produk->nama }}</span>
    </div>

    {{-- Product Detail --}}
    <div class="product-detail">
        <div>
            @if($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="product-detail-img">
            @else
                <div class="product-detail-img" style="display:flex;align-items:center;justify-content:center;background:var(--color-bg-alt);color:var(--color-text-muted);min-height:400px;border-radius:var(--radius-lg);"><i data-lucide="cake" style="width:64px;height:64px;"></i></div>
            @endif
        </div>

        <div class="product-detail-info">
            <h1>{{ $produk->nama }}</h1>
            <div class="product-detail-price">{{ $produk->harga_formatted }}</div>

            <div class="product-detail-desc">
                {!! nl2br(e($produk->deskripsi)) !!}
            </div>

            <a href="{{ route('pesanan.create', $produk) }}" class="btn btn-primary btn-lg btn-block">PESAN SEKARANG</a>
        </div>
    </div>
</div>
@endsection

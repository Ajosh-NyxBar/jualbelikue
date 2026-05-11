@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Patisserie d\'Artiste')

@section('content')
<div class="success-page">
    <div class="success-card">
        <div class="success-icon"><i data-lucide="check-circle" style="width:48px;height:48px;color:var(--color-primary);"></i></div>

        <h2>Terima kasih!</h2>
        <p>Pesanan Anda telah berhasil dikirim.</p>

        <div class="success-divider"></div>

        <div class="success-detail">
            <div class="success-detail-row">
                <span>No. Pesanan</span>
                <span>#{{ str_pad($pesanan->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="success-detail-row">
                <span>Produk</span>
                <span>{{ $pesanan->produk->nama }}</span>
            </div>
            <div class="success-detail-row">
                <span>Jumlah</span>
                <span>{{ $pesanan->jumlah }} pcs</span>
            </div>
            <div class="success-detail-row">
                <span>Tanggal Ambil</span>
                <span>{{ $pesanan->tanggal_ambil->format('d M Y') }}</span>
            </div>
            <div class="success-detail-row">
                <span>Status</span>
                <span class="badge badge-pending">{{ $pesanan->status_label }}</span>
            </div>
            <div class="success-detail-row">
                <span>Total</span>
                <span style="color:var(--color-primary);font-family:var(--font-heading);">{{ $pesanan->total_formatted }}</span>
            </div>
        </div>

        <p style="font-size:0.82rem;color:var(--color-text-muted);">Pembayaran dilakukan secara cash saat pengambilan/pengiriman.</p>

        <div class="success-actions">
            <a href="{{ route('pesanan.create', $pesanan->produk) }}" class="btn btn-secondary"><i data-lucide="arrow-left" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-right:4px;"></i> Kembali ke form pemesanan</a>
            <a href="{{ route('home') }}" class="btn btn-primary">Lengkap</a>
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Total Pesanan</span>
            <div class="stat-card-icon icon-primary"><i data-lucide="clipboard-list" style="width:24px;height:24px;"></i></div>
        </div>
        <div class="stat-card-value">{{ number_format($totalPesanan) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Total Pendapatan</span>
            <div class="stat-card-icon icon-success"><i data-lucide="wallet" style="width:24px;height:24px;"></i></div>
        </div>
        <div class="stat-card-value" style="font-size:1.4rem;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Total Produk</span>
            <div class="stat-card-icon icon-info"><i data-lucide="cake" style="width:24px;height:24px;"></i></div>
        </div>
        <div class="stat-card-value">{{ number_format($totalProduk) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Pesanan Pending</span>
            <div class="stat-card-icon icon-warning"><i data-lucide="hourglass" style="width:24px;height:24px;"></i></div>
        </div>
        <div class="stat-card-value">{{ number_format($pesananPending) }}</div>
    </div>
</div>

{{-- Recent Orders --}}
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Pesanan Terbaru</h3>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    <div class="admin-card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPesanans as $pesanan)
                        <tr>
                            <td>#{{ str_pad($pesanan->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $pesanan->nama_pelanggan }}</td>
                            <td>{{ $pesanan->produk->nama ?? '-' }}</td>
                            <td>{{ $pesanan->jumlah }}</td>
                            <td>{{ $pesanan->total_formatted }}</td>
                            <td><span class="badge {{ $pesanan->status_badge }}">{{ $pesanan->status_label }}</span></td>
                            <td>{{ $pesanan->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted" style="padding:32px;">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

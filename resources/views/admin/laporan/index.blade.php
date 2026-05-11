@extends('layouts.admin')

@section('page-title', 'Laporan Penjualan')

@section('content')
{{-- Date Filter --}}
<form method="GET" action="{{ route('admin.laporan.index') }}" class="filter-bar">
    <div class="filter-group">
        <label>Dari Tanggal</label>
        <input type="date" name="dari_tanggal" class="form-control" value="{{ $dariTanggal }}">
    </div>

    <div class="filter-group">
        <label>Sampai Tanggal</label>
        <input type="date" name="sampai_tanggal" class="form-control" value="{{ $sampaiTanggal }}">
    </div>

    <div class="filter-group" style="justify-content:flex-end;">
        <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
    </div>
</form>

{{-- Summary Stats --}}
<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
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
        <div class="stat-card-value" style="font-size:1.3rem;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Pesanan Selesai</span>
            <div class="stat-card-icon icon-info"><i data-lucide="check-circle" style="width:24px;height:24px;"></i></div>
        </div>
        <div class="stat-card-value">{{ number_format($pesananSelesai) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Pesanan Pending</span>
            <div class="stat-card-icon icon-warning"><i data-lucide="hourglass" style="width:24px;height:24px;"></i></div>
        </div>
        <div class="stat-card-value">{{ number_format($pesananPending) }}</div>
    </div>
</div>

{{-- Revenue Chart --}}
@if($dailyRevenue->count() > 0)
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Pendapatan Harian</h3>
    </div>
    <div class="admin-card-body">
        @php
            $maxRevenue = $dailyRevenue->max('total') ?: 1;
        @endphp
        <div class="report-chart" style="padding-bottom:44px;">
            @foreach($dailyRevenue as $day)
                <div class="chart-bar" style="height: {{ ($day->total / $maxRevenue) * 100 }}%;">
                    <span class="chart-bar-value">{{ number_format($day->total / 1000) }}K</span>
                    <span class="chart-bar-label">{{ \Carbon\Carbon::parse($day->tanggal)->format('d/m') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Top Products --}}
@if($topProducts->count() > 0)
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Produk Terlaris</h3>
    </div>
    <div class="admin-card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Produk</th>
                        <th>Total Terjual</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $item->produk->nama ?? '-' }}</strong></td>
                            <td>{{ number_format($item->total_terjual) }} pcs</td>
                            <td>Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- Detailed Order List --}}
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Detail Pesanan</h3>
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
                    @forelse($pesanans as $pesanan)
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
                            <td colspan="7" class="text-center text-muted" style="padding:32px;">Tidak ada data untuk periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pagination --}}
<div class="pagination-wrapper">
    {{ $pesanans->appends(request()->query())->links() }}
</div>
@endsection

@extends('layouts.admin')

@section('page-title', 'Kelola Pesanan')

@section('content')
{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.pesanan.index') }}" class="filter-bar">
    <div class="filter-group">
        <label>Cari Pelanggan</label>
        <input type="text" name="search" class="form-control" placeholder="Nama pelanggan..." value="{{ request('search') }}">
    </div>

    <div class="filter-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
    </div>

    <div class="filter-group">
        <label>Dari Tanggal</label>
        <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}">
    </div>

    <div class="filter-group">
        <label>Sampai Tanggal</label>
        <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}">
    </div>

    <div class="filter-group" style="justify-content:flex-end;">
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </div>

    @if(request()->hasAny(['search', 'status', 'dari_tanggal', 'sampai_tanggal']))
        <div class="filter-group" style="justify-content:flex-end;">
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        </div>
    @endif
</form>

{{-- Orders Table --}}
<div class="admin-card">
    <div class="admin-card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>No HP</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Tgl Ambil</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanans as $pesanan)
                        <tr>
                            <td>#{{ str_pad($pesanan->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td><strong>{{ $pesanan->nama_pelanggan }}</strong></td>
                            <td>{{ $pesanan->no_hp }}</td>
                            <td>{{ $pesanan->produk->nama ?? '-' }}</td>
                            <td>{{ $pesanan->jumlah }}</td>
                            <td>{{ $pesanan->total_formatted }}</td>
                            <td>{{ $pesanan->tanggal_ambil->format('d M Y') }}</td>
                            <td>
                                <form action="{{ route('admin.pesanan.updateStatus', $pesanan) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="status-select" onchange="this.form.submit()">
                                        <option value="pending" {{ $pesanan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="diproses" {{ $pesanan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="selesai" {{ $pesanan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="dibatalkan" {{ $pesanan->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="actions-group">
                                    <a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    <form action="{{ route('admin.pesanan.destroy', $pesanan) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm" onclick="showConfirm('Hapus Pesanan', 'Yakin ingin menghapus pesanan ini? Tindakan ini tidak bisa dibatalkan.', function(){ this.closest('.delete-form').submit(); }.bind(this))">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted" style="padding:32px;">Belum ada pesanan.</td>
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

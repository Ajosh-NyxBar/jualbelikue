@extends('layouts.admin')

@section('page-title', 'Detail Pesanan')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Pesanan #{{ str_pad($pesanan->id, 5, '0', STR_PAD_LEFT) }}</h3>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-secondary btn-sm"><i data-lucide="arrow-left" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-right:4px;"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <div class="detail-grid">
            <div>
                <div class="detail-label">Nama Pelanggan</div>
                <div class="detail-value">{{ $pesanan->nama_pelanggan }}</div>

                <div class="detail-label">Nomor HP</div>
                <div class="detail-value">{{ $pesanan->no_hp }}</div>

                <div class="detail-label">Alamat</div>
                <div class="detail-value">{{ $pesanan->alamat }}</div>

                <div class="detail-label">Catatan</div>
                <div class="detail-value">{{ $pesanan->catatan ?: '-' }}</div>
            </div>

            <div>
                <div class="detail-label">Produk</div>
                <div class="detail-value">{{ $pesanan->produk->nama ?? '-' }}</div>

                <div class="detail-label">Jumlah</div>
                <div class="detail-value">{{ $pesanan->jumlah }} pcs</div>

                <div class="detail-label">Total Harga</div>
                <div class="detail-value" style="font-family:var(--font-heading);font-size:1.3rem;color:var(--color-primary);">{{ $pesanan->total_formatted }}</div>

                <div class="detail-label">Tanggal Ambil/Kirim</div>
                <div class="detail-value">{{ $pesanan->tanggal_ambil->format('d F Y') }}</div>

                <div class="detail-label">Tanggal Pesan</div>
                <div class="detail-value">{{ $pesanan->created_at->format('d F Y, H:i') }}</div>

                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <form action="{{ route('admin.pesanan.updateStatus', $pesanan) }}" method="POST" style="display:flex;gap:8px;align-items:center;">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="status-select">
                            <option value="pending" {{ $pesanan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="diproses" {{ $pesanan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ $pesanan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ $pesanan->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="detail-label" style="margin-top:16px;">Metode Pembayaran</div>
        <div class="detail-value"><span class="badge badge-done"><i data-lucide="banknote" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-right:4px;"></i> Cash (Bayar di Tempat)</span></div>
    </div>
</div>
@endsection

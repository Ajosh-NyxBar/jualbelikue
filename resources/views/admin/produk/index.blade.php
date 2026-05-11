@extends('layouts.admin')

@section('page-title', 'Kelola Produk')

@section('content')
{{-- Header --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <form method="GET" action="{{ route('admin.produk.index') }}" style="display:flex;gap:8px;">
        <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}" style="max-width:250px;padding:9px 14px;font-size:0.85rem;">
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
    </form>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">+ Tambah Produk</a>
</div>

{{-- Products Table --}}
<div class="admin-card">
    <div class="admin-card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $produk)
                        <tr>
                            <td>
                                @if($produk->gambar)
                                    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="product-thumb">
                                @else
                                    <div class="product-thumb" style="display:flex;align-items:center;justify-content:center;background:var(--color-bg-alt);"><i data-lucide="cake" style="width:20px;height:20px;"></i></div>
                                @endif
                            </td>
                            <td><strong>{{ $produk->nama }}</strong></td>
                            <td>{{ ucfirst($produk->kategori) }}</td>
                            <td>{{ $produk->harga_formatted }}</td>
                            <td>{{ $produk->stok }}</td>
                            <td>
                                @if($produk->aktif)
                                    <span class="badge badge-done">Aktif</span>
                                @else
                                    <span class="badge badge-cancel">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions-group">
                                    <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm" onclick="showConfirm('Hapus Produk', 'Yakin ingin menghapus produk ini? Tindakan ini tidak bisa dibatalkan.', function(){ this.closest('.delete-form').submit(); }.bind(this))">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted" style="padding:32px;">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pagination --}}
<div class="pagination-wrapper">
    {{ $produks->links() }}
</div>
@endsection

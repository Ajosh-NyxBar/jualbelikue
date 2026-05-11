@extends('layouts.admin')

@section('page-title', 'Edit Produk')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Edit Produk: {{ $produk->nama }}</h3>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary btn-sm"><i data-lucide="arrow-left" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-right:4px;"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data" class="admin-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Produk</label>
                <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $produk->nama) }}" required>
                @error('nama')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" class="form-control" value="{{ old('harga', $produk->harga) }}" min="0" required>
                    @error('harga')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <input type="text" id="kategori" name="kategori" class="form-control" value="{{ old('kategori', $produk->kategori) }}" required>
                    @error('kategori')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" class="form-control" value="{{ old('stok', $produk->stok) }}" min="0" required>
                    @error('stok')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="gambar">Gambar Produk</label>
                    <input type="file" id="gambar" name="gambar" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                    <small style="font-size:0.75rem;color:var(--color-text-muted);">Kosongkan jika tidak ingin mengganti gambar. Max 2MB.</small>
                    @error('gambar')
                        <div class="form-error">{{ $message }}</div>
                    @enderror

                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="image-preview">
                    @endif
                </div>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" name="aktif" id="aktif" value="1" {{ old('aktif', $produk->aktif) ? 'checked' : '' }}>
                    <label for="aktif" style="margin:0;font-weight:400;">Aktifkan produk (tampil di katalog)</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('page-title', 'Tambah Produk')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Form Tambah Produk</h3>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary btn-sm"><i data-lucide="arrow-left" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-right:4px;"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="admin-form">
            @csrf

            <div class="form-group">
                <label for="nama">Nama Produk</label>
                <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Contoh: Red Velvet Cake" required>
                @error('nama')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" class="form-control" value="{{ old('harga') }}" placeholder="450000" min="0" required>
                    @error('harga')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <input type="text" id="kategori" name="kategori" class="form-control" value="{{ old('kategori') }}" placeholder="Contoh: entremet, tart, cake" required>
                    @error('kategori')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4" placeholder="Tulis deskripsi produk yang menarik..." required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" class="form-control" value="{{ old('stok', 0) }}" min="0" required>
                    @error('stok')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="gambar">Gambar Produk</label>
                    <input type="file" id="gambar" name="gambar" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                    <small style="font-size:0.75rem;color:var(--color-text-muted);">Max 2MB. Format: JPG, PNG, WebP</small>
                    @error('gambar')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" name="aktif" id="aktif" value="1" {{ old('aktif', true) ? 'checked' : '' }}>
                    <label for="aktif" style="margin:0;font-weight:400;">Aktifkan produk (tampil di katalog)</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">Simpan Produk</button>
        </form>
    </div>
</div>
@endsection

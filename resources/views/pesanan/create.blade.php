@extends('layouts.app')

@section('title', 'Pesan ' . $produk->nama . ' - Patisserie d\'Artiste')

@section('content')
<div class="container">
    <div class="order-section">
        {{-- Left: Form --}}
        <div class="order-form-container">
            <h1>Form Pemesanan</h1>
            <p>Lengkapi detail di bawah ini untuk memulai pesanan manis Anda. Kami akan menangani sisanya dengan penuh kehati-hatian.</p>

            <form action="{{ route('pesanan.store') }}" method="POST" class="order-form" id="orderForm">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id }}">

                {{-- Product info --}}
                <div style="background:var(--color-bg);padding:14px;border-radius:var(--radius-sm);margin-bottom:20px;display:flex;align-items:center;gap:12px;">
                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" style="width:48px;height:48px;border-radius:8px;object-fit:cover;">
                    @else
                        <div style="width:48px;height:48px;border-radius:8px;background:var(--color-secondary-light);display:flex;align-items:center;justify-content:center;"><i data-lucide="cake" style="width:20px;height:20px;"></i></div>
                    @endif
                    <div>
                        <strong style="font-size:0.9rem;">{{ $produk->nama }}</strong>
                        <div style="font-size:0.82rem;color:var(--color-primary);">{{ $produk->harga_formatted }} / pcs</div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nama_pelanggan">Nama Pelanggan</label>
                        <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control" placeholder="Tuliskan nama lengkap Anda" value="{{ old('nama_pelanggan') }}" required>
                        @error('nama_pelanggan')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="no_hp">Nomor HP</label>
                        <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" required>
                        @error('no_hp')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Pengiriman</label>
                    <textarea id="alamat" name="alamat" class="form-control" placeholder="Tuliskan alamat lengkap pengiriman" required>{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah</label>
                        <div class="quantity-control">
                            <button type="button" class="quantity-btn" onclick="changeQty(-1)">−</button>
                            <input type="number" name="jumlah" class="quantity-input" id="jumlahInput" value="{{ old('jumlah', 1) }}" min="1" max="100" readonly>
                            <button type="button" class="quantity-btn" onclick="changeQty(1)">+</button>
                        </div>
                        @error('jumlah')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tanggal_ambil">Tanggal Ambil/Kirim</label>
                        <input type="date" id="tanggal_ambil" name="tanggal_ambil" class="form-control" value="{{ old('tanggal_ambil', now()->addDay()->format('Y-m-d')) }}" min="{{ now()->format('Y-m-d') }}" required>
                        @error('tanggal_ambil')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="catatan">Catatan (opsional)</label>
                    <textarea id="catatan" name="catatan" class="form-control" placeholder="Tulis catatan khusus, contoh: ucapan di kue, dsb." style="min-height:70px;">{{ old('catatan') }}</textarea>
                </div>

                {{-- Total estimate --}}
                <div style="background:var(--color-bg);padding:14px;border-radius:var(--radius-sm);margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:0.88rem;color:var(--color-text-light);">Estimasi Total</span>
                    <span style="font-family:var(--font-heading);font-size:1.2rem;font-weight:700;color:var(--color-primary);" id="totalEstimate">{{ $produk->harga_formatted }}</span>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">Kirim Pesanan <i data-lucide="arrow-right" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-left:4px;"></i></button>
            </form>
        </div>

        {{-- Right: Visual --}}
        <div class="order-visual">
            @if($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="order-visual-img">
            @else
                <div class="order-visual-img" style="display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, var(--color-secondary-light), var(--color-bg-alt));"><i data-lucide="cake" style="width:80px;height:80px;color:var(--color-text-muted);"></i></div>
            @endif
            <div class="order-visual-overlay">
                <h2>Setiap gigitan adalah mahakarya.</h2>
                <p>Dibuat dengan bahan premium dan penuh cinta.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const harga = {{ $produk->harga }};

    function changeQty(delta) {
        const input = document.getElementById('jumlahInput');
        let val = parseInt(input.value) + delta;
        if (val < 1) val = 1;
        if (val > 100) val = 100;
        input.value = val;
        updateTotal();
    }

    function updateTotal() {
        const qty = parseInt(document.getElementById('jumlahInput').value);
        const total = harga * qty;
        document.getElementById('totalEstimate').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Form validation
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        const noHp = document.getElementById('no_hp').value;
        if (!/^0[0-9]{8,13}$/.test(noHp)) {
            e.preventDefault();
            showModal('Nomor HP Tidak Valid', 'Format nomor HP salah. Gunakan format yang benar, contoh: 081234567890', 'error');
            return false;
        }
    });
</script>
@endpush
@endsection

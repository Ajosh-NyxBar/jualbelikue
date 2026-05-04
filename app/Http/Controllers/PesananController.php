<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Show order form for a specific product.
     */
    public function create(Produk $produk)
    {
        if (!$produk->aktif) {
            abort(404);
        }

        return view('pesanan.create', compact('produk'));
    }

    /**
     * Store a new order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:500',
            'jumlah' => 'required|integer|min:1|max:100',
            'tanggal_ambil' => 'required|date|after_or_equal:today',
            'catatan' => 'nullable|string|max:500',
        ], [
            'produk_id.required' => 'Produk harus dipilih.',
            'produk_id.exists' => 'Produk tidak ditemukan.',
            'nama_pelanggan.required' => 'Nama pelanggan harus diisi.',
            'no_hp.required' => 'Nomor HP harus diisi.',
            'alamat.required' => 'Alamat harus diisi.',
            'jumlah.required' => 'Jumlah harus diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'tanggal_ambil.required' => 'Tanggal ambil harus diisi.',
            'tanggal_ambil.after_or_equal' => 'Tanggal ambil tidak boleh di masa lalu.',
        ]);

        $produk = Produk::findOrFail($validated['produk_id']);
        $validated['total_harga'] = $produk->harga * $validated['jumlah'];
        $validated['status'] = 'pending';

        $pesanan = Pesanan::create($validated);

        return redirect()->route('pesanan.success', $pesanan->id);
    }

    /**
     * Show success page after order.
     */
    public function success(Pesanan $pesanan)
    {
        $pesanan->load('produk');
        return view('pesanan.success', compact('pesanan'));
    }
}

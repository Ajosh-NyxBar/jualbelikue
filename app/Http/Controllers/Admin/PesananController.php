<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Display a listing of orders with filters.
     */
    public function index(Request $request)
    {
        $query = Pesanan::with('produk');

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by customer name
        if ($request->filled('search')) {
            $query->where('nama_pelanggan', 'like', '%' . $request->search . '%');
        }

        // Date filter
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('created_at', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('created_at', '<=', $request->sampai_tanggal);
        }

        $pesanans = $query->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.pesanan.index', compact('pesanans'));
    }

    /**
     * Show order detail.
     */
    public function show(Pesanan $pesanan)
    {
        $pesanan->load('produk');
        return view('admin.pesanan.show', compact('pesanan'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,diproses,selesai,dibatalkan',
        ]);

        $pesanan->update($validated);

        return redirect()->back()
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    /**
     * Delete an order.
     */
    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }
}

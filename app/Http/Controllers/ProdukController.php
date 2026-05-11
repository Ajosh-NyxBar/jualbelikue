<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display the product catalog.
     */
    public function index(Request $request)
    {
        $query = Produk::aktif();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', '%' . $search . '%');
        }

        // Category filter
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $produks = $query->orderBy('created_at', 'desc')
            ->paginate(9);

        $kategoris = Produk::aktif()
            ->select('kategori')
            ->distinct()
            ->pluck('kategori');

        return view('produk.index', compact('produks', 'kategoris'));
    }

    /**
     * Display a single product detail.
     */
    public function show(Produk $produk)
    {
        if (!$produk->aktif) {
            abort(404);
        }

        return view('produk.show', compact('produk'));
    }
}

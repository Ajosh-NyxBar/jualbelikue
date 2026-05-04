<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with featured products.
     */
    public function index()
    {
        $produks = Produk::aktif()
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('home', compact('produks'));
    }
}

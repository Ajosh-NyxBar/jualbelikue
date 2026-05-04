<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard with statistics.
     */
    public function index(Request $request)
    {
        // Total statistics
        $totalPesanan = Pesanan::count();
        $totalPendapatan = Pesanan::where('status', 'selesai')->sum('total_harga');
        $totalProduk = Produk::count();
        $pesananPending = Pesanan::where('status', 'pending')->count();

        // Recent orders
        $recentPesanans = Pesanan::with('produk')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Monthly revenue for chart (last 6 months)
        // Use database-agnostic date extraction
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            $monthExpr = DB::raw('MONTH(created_at) as bulan');
            $yearExpr = DB::raw('YEAR(created_at) as tahun');
        } else {
            // SQLite
            $monthExpr = DB::raw("CAST(strftime('%m', created_at) AS INTEGER) as bulan");
            $yearExpr = DB::raw("CAST(strftime('%Y', created_at) AS INTEGER) as tahun");
        }

        $monthlyRevenue = Pesanan::where('status', 'selesai')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->select(
                $monthExpr,
                $yearExpr,
                DB::raw('SUM(total_harga) as total')
            )
            ->groupBy('bulan', 'tahun')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        return view('admin.dashboard', compact(
            'totalPesanan',
            'totalPendapatan',
            'totalProduk',
            'pesananPending',
            'recentPesanans',
            'monthlyRevenue'
        ));
    }
}

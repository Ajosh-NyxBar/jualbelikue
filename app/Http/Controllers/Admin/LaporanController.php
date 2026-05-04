<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Display sales report with filters.
     */
    public function index(Request $request)
    {
        $dariTanggal = $request->input('dari_tanggal', Carbon::now()->startOfMonth()->toDateString());
        $sampaiTanggal = $request->input('sampai_tanggal', Carbon::now()->toDateString());

        // Summary statistics
        $totalPesanan = Pesanan::whereBetween('created_at', [$dariTanggal, Carbon::parse($sampaiTanggal)->endOfDay()])
            ->count();

        $totalPendapatan = Pesanan::where('status', 'selesai')
            ->whereBetween('created_at', [$dariTanggal, Carbon::parse($sampaiTanggal)->endOfDay()])
            ->sum('total_harga');

        $pesananSelesai = Pesanan::where('status', 'selesai')
            ->whereBetween('created_at', [$dariTanggal, Carbon::parse($sampaiTanggal)->endOfDay()])
            ->count();

        $pesananPending = Pesanan::where('status', 'pending')
            ->whereBetween('created_at', [$dariTanggal, Carbon::parse($sampaiTanggal)->endOfDay()])
            ->count();

        // Daily revenue data - database-agnostic
        $driver = DB::getDriverName();
        $dateExpr = ($driver === 'mysql')
            ? DB::raw('DATE(created_at) as tanggal')
            : DB::raw("strftime('%Y-%m-%d', created_at) as tanggal");

        $dailyRevenue = Pesanan::where('status', 'selesai')
            ->whereBetween('created_at', [$dariTanggal, Carbon::parse($sampaiTanggal)->endOfDay()])
            ->select(
                $dateExpr,
                DB::raw('SUM(total_harga) as total'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // Top products
        $topProducts = Pesanan::where('status', 'selesai')
            ->whereBetween('created_at', [$dariTanggal, Carbon::parse($sampaiTanggal)->endOfDay()])
            ->select('produk_id', DB::raw('SUM(jumlah) as total_terjual'), DB::raw('SUM(total_harga) as total_pendapatan'))
            ->groupBy('produk_id')
            ->with('produk:id,nama')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Detailed list
        $pesanans = Pesanan::with('produk:id,nama')
            ->whereBetween('created_at', [$dariTanggal, Carbon::parse($sampaiTanggal)->endOfDay()])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.laporan.index', compact(
            'dariTanggal',
            'sampaiTanggal',
            'totalPesanan',
            'totalPendapatan',
            'pesananSelesai',
            'pesananPending',
            'dailyRevenue',
            'topProducts',
            'pesanans'
        ));
    }
}

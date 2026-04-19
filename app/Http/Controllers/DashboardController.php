<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // 1. Ambil Data Statistik (Fokus pada bulan ini untuk pendapatan & transaksi)
        $pendapatanBulanIni = Transaksi::whereMonth('created_at', $now->month)
                                       ->whereYear('created_at', $now->year)
                                       ->sum('total_harga');

        $transaksiBulanIni = Transaksi::whereMonth('created_at', $now->month)
                                      ->whereYear('created_at', $now->year)
                                      ->count();

        // Cek produk yang stoknya tersisa 5 atau kurang
        $stokMenipis = Produk::where('stok', '<=', 5)->count();
        
        $totalProduk = Produk::count();

        $stats = [
            'pendapatan' => $pendapatanBulanIni,
            'transaksi' => $transaksiBulanIni,
            'stok_menipis' => $stokMenipis,
            'total_produk' => $totalProduk
        ];

        // 2. Data Grafik Penjualan (Query efisien dengan Group By bulan untuk tahun ini)
        $penjualanBulanan = Transaksi::selectRaw('MONTH(created_at) as bulan, SUM(total_harga) as total')
                                     ->whereYear('created_at', $now->year)
                                     ->groupBy('bulan')
                                     ->pluck('total', 'bulan')
                                     ->toArray();

        $labels = [];
        $data = [];
        $bulanIndo = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        // Susun array untuk 12 bulan (Jika bulan belum ada transaksi, isi dengan 0)
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = $bulanIndo[$i - 1];
            $data[] = $penjualanBulanan[$i] ?? 0;
        }

        $chartData = [
            'labels' => $labels,
            'data' => $data
        ];

        // 3. Ambil 5 Transaksi Terakhir untuk list di dashboard
        $transaksiTerakhir = Transaksi::with('user')->latest()->take(5)->get();

        return view('admin.index', compact('stats', 'chartData', 'transaksiTerakhir'));
    }
}
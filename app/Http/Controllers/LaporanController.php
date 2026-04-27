<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    // Fungsi bantuan (Helper) agar kita tidak menulis ulang logika filter yang panjang
    private function getFilteredQuery(Request $request)
    {
        $query = Transaksi::with(['user', 'details.produk'])->latest();

        if ($request->filled('search')) {
            $query->where('invoice', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        } elseif ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date . ' 00:00:00');
        } elseif ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
        }

        if ($request->filled('bulan') && $request->bulan != 'all') {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->filled('tahun') && $request->tahun != 'all') {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->filled('user_id') && $request->user_id != 'all') {
            $query->where('user_id', $request->user_id);
        }

        return $query;
    }

    public function index(Request $request)
    {
        // 1. Ambil query yang sudah difilter dari helper di atas
        $query = $this->getFilteredQuery($request);

        // 2. Hitung Ringkasan
        $summaryQuery = clone $query;
        $totalPendapatan = $summaryQuery->sum('total_harga');
        $totalTransaksi = $summaryQuery->count();

        // 3. Eksekusi Pagination
        $perPage = $request->input('per_page', 10);
        $laporan = $query->paginate($perPage)->withQueryString();

        // 4. Data untuk dropdown filter
        $kasir = User::where('role', 'kasir')->orWhere('role', 'admin')->get();
        $setting = Setting::first();
        $tahunList = Transaksi::selectRaw('YEAR(created_at) as tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        return view('admin.laporan.index', compact('laporan', 'totalPendapatan', 'totalTransaksi', 'kasir', 'tahunList', 'setting'));
    }

    // ==========================================
    // FUNGSI BARU KHUSUS EXPORT EXCEL
    // ==========================================
    public function exportExcel(Request $request)
    {
        // 1. Ambil query yang sudah difilter (Sama persis dengan yang tampil di layar)
        $query = $this->getFilteredQuery($request);
        
        // 2. Eksekusi download menggunakan library Excel
        return Excel::download(new LaporanExport($query), 'Laporan_Penjualan_' . date('d_M_Y_H_i') . '.xlsx');
    }
}
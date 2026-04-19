<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['user', 'details.produk'])->latest();

        // 1. Filter Pencarian (No Invoice)
        if ($request->filled('search')) {
            $query->where('invoice', 'like', '%' . $request->search . '%');
        }

        // 2. Filter Tanggal Spesifik / Rentang
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        } elseif ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date . ' 00:00:00');
        } elseif ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
        }

        // 3. Filter Bulan
        if ($request->filled('bulan') && $request->bulan != 'all') {
            $query->whereMonth('created_at', $request->bulan);
        }

        // 4. Filter Tahun
        if ($request->filled('tahun') && $request->tahun != 'all') {
            $query->whereYear('created_at', $request->tahun);
        }

        // 5. Filter Kasir
        if ($request->filled('user_id') && $request->user_id != 'all') {
            $query->where('user_id', $request->user_id);
        }

        // ==========================================
        // FITUR EXPORT EXCEL (CSV)
        // ==========================================
        if ($request->has('export') && $request->export === 'excel') {
            return $this->exportCSV($query);
        }

        // 6. Hitung Ringkasan
        $summaryQuery = clone $query;
        $totalPendapatan = $summaryQuery->sum('total_harga');
        $totalTransaksi = $summaryQuery->count();

        // 7. Eksekusi Pagination
        $perPage = $request->input('per_page', 10);
        $laporan = $query->paginate($perPage)->withQueryString();

        $kasir = User::where('role', 'kasir')->orWhere('role', 'admin')->get();
        $setting = Setting::first();

        // Siapkan list tahun untuk dropdown (dari transaksi paling lama ke sekarang)
        $tahunList = Transaksi::selectRaw('YEAR(created_at) as tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        return view('admin.laporan.index', compact('laporan', 'totalPendapatan', 'totalTransaksi', 'kasir', 'tahunList', 'setting'));
    }

    // Fungsi Privat untuk Export CSV murni
    private function exportCSV($query)
    {
        $laporan = $query->get();
        $fileName = 'Laporan_Penjualan_' . date('Ymd_His') . '.csv';

        $response = new StreamedResponse(function() use ($laporan) {
            $handle = fopen('php://output', 'w');
            
            // Header Kolom Excel
            fputcsv($handle, ['Tanggal', 'Waktu', 'No. Invoice', 'Kasir', 'Total Item', 'Total Transaksi (Rp)']);

            // Isi Data
            foreach ($laporan as $row) {
                fputcsv($handle, [
                    $row->created_at->format('Y-m-d'),
                    $row->created_at->format('H:i:s'),
                    $row->invoice,
                    $row->user->name,
                    $row->details->sum('qty'),
                    $row->total_harga
                ]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

        return $response;
    }
}
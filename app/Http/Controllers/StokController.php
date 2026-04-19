<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function index(Request $request)
    {
        // 1. Inisiasi Query dengan relasi
        $query = StokLog::with(['produk', 'user'])->latest();

        // 2. Filter Pencarian (Nama Produk atau Keterangan)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('produk', function($qProduk) use ($search) {
                    $qProduk->where('nama_produk', 'like', '%' . $search . '%');
                })
                ->orWhere('keterangan', 'like', '%' . $search . '%');
            });
        }

        // 3. Filter Tipe Transaksi (Masuk/Keluar)
        if ($request->filled('tipe') && $request->tipe != 'all') {
            $query->where('tipe', $request->tipe);
        }

        // 4. Eksekusi Pagination
        $perPage = $request->input('per_page', 25); // Default 25 baris untuk log
        $riwayat = $query->paginate($perPage)->withQueryString();

        // Data untuk dropdown di Modal Update Manual
        $produk = Produk::orderBy('nama_produk')->get();
        
        return view('admin.stok.index', compact('riwayat', 'produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request) {
            $produk = Produk::lockForUpdate()->find($request->produk_id);
            $stokSebelum = $produk->stok;
            
            if ($request->tipe === 'masuk') {
                $produk->increment('stok', $request->jumlah);
            } else {
                if ($produk->stok < $request->jumlah) {
                    throw new \Exception('Stok tidak mencukupi!');
                }
                $produk->decrement('stok', $request->jumlah);
            }

            StokLog::create([
                'produk_id' => $produk->id,
                'user_id' => Auth::id(),
                'tipe' => $request->tipe,
                'jumlah' => $request->jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $produk->stok,
                'keterangan' => $request->keterangan ?? 'Update manual oleh Admin'
            ]);
        });

        return back()->with('success', 'Stok berhasil diperbarui secara real-time!');
    }
}
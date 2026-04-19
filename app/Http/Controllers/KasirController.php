<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->where('stok', '>', 0)->get();
        $kategori = Kategori::all();
        
        return view('admin.kasir.index', compact('produk', 'kategori'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array',
            'bayar' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'kembali' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $invoice = 'INV-' . date('YmdHis') . '-' . rand(100, 999);
            
            $transaksi = Transaksi::create([
                'invoice' => $invoice,
                'user_id' => Auth::id(),
                'total_harga' => $request->total,
                'bayar' => $request->bayar,
                'kembali' => $request->kembali,
            ]);

            foreach ($request->cart as $item) {
                $produk = Produk::lockForUpdate()->find($item['id']);
                
                if (!$produk || $produk->stok < $item['qty']) {
                    throw new \Exception("Stok {$item['nama']} tidak mencukupi atau produk tidak ditemukan!");
                }

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $produk->id,
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga'],
                    'subtotal' => $item['harga'] * $item['qty'],
                ]);

                $stokSebelum = $produk->stok;
                
                // Kurangi stok di memory dan database secara sinkron agar Log akurat
                $produk->stok -= $item['qty'];
                $produk->save();

                StokLog::create([
                    'produk_id' => $produk->id,
                    'user_id' => Auth::id(),
                    'tipe' => 'keluar',
                    'jumlah' => $item['qty'],
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $produk->stok, // Sekarang data ini dipastikan sinkron dan akurat
                    'keterangan' => 'Penjualan ' . $invoice
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'transaksi' => $transaksi,
                'cart' => $request->cart,
                'kasir' => Auth::user()->name,
                'waktu' => now()->format('d/m/Y H:i')
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false, 
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        // 1. Inisialisasi Query Produk dengan relasi kategori
        $query = Produk::with('kategori')->latest();

        // 2. Filter Pencarian (Nama Produk atau SKU)
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_produk', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        // 3. Filter berdasarkan Kategori
        if ($request->filled('kategori_id') && $request->kategori_id != 'all') {
            $query->where('kategori_id', $request->kategori_id);
        }

        // 4. Eksekusi Pagination
        $perPage = $request->input('per_page', 10);
        $produk = $query->paginate($perPage)->withQueryString();

        // 5. Ambil data kategori sekaligus menghitung jumlah produk di dalamnya untuk Summary Card
        // Asumsi kamu sudah menambahkan relasi produks() di Model Kategori
        $kategori = Kategori::withCount('produks')->get(); 
        $totalSemuaProduk = Produk::count();

        return view('admin.produk.index', compact('produk', 'kategori', 'totalSemuaProduk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'sku' => 'required|string|unique:produks,sku',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'sku' => 'required|string|unique:produks,sku,' . $produk->id,
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return back()->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }
        
        $produk->delete();

        return back()->with('success', 'Produk berhasil dihapus!');
    }
}
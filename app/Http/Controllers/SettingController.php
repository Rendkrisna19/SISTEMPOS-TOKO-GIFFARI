<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil data setting pertama (karena kita hanya butuh 1 baris data pengaturan)
        $setting = Setting::first();
        return view('admin.setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'logo_toko' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $setting = Setting::first();
        $data = $request->except('logo_toko');

        // Handle upload logo baru
        if ($request->hasFile('logo_toko')) {
            // Hapus logo lama jika ada
            if ($setting && $setting->logo_toko && Storage::disk('public')->exists($setting->logo_toko)) {
                Storage::disk('public')->delete($setting->logo_toko);
            }
            $data['logo_toko'] = $request->file('logo_toko')->store('setting', 'public');
        }

        // Update atau Buat baru (jika tabel masih kosong)
        Setting::updateOrCreate(
            ['id' => 1], // Selalu gunakan ID 1
            $data
        );

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui!');
    }
}
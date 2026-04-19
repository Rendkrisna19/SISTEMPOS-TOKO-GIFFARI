<x-app-layout>
    <div class="mb-6 pb-2 border-b-2 border-slate-200 dark:border-slate-700 flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-semibold text-slate-800 dark:text-white uppercase tracking-tight">Pengaturan Sistem</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Konfigurasi identitas toko, logo, dan informasi kontak.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm max-w-4xl">
        <div class="bg-slate-100 dark:bg-slate-700/50 px-4 py-3 border-b border-slate-300 dark:border-slate-700 flex items-center">
            <i class="fa-solid fa-store mr-2 text-pos-header"></i>
            <h3 class="font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider text-xs">Profil Toko</h3>
        </div>

        <form action="{{ route('setting.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2 space-y-5">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Nama Toko / Sistem <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_toko" value="{{ old('nama_toko', $setting->nama_toko ?? 'Giffari Store') }}" required
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white text-sm transition-colors">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $setting->telepon ?? '') }}" placeholder="0812-xxxx-xxxx"
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white text-sm transition-colors">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Alamat Lengkap Toko</label>
                        <textarea name="alamat" rows="4" placeholder="Jalan Contoh No. 123, Kota..."
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white text-sm transition-colors">{{ old('alamat', $setting->alamat ?? '') }}</textarea>
                        <p class="text-[10px] text-slate-500 mt-1 italic">*Alamat ini akan ditampilkan pada struk cetak kasir.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-2 uppercase tracking-widest">Logo Toko (Opsional)</label>
                        
                        <div class="w-full h-48 bg-slate-100 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 flex items-center justify-center relative overflow-hidden mb-3" id="logoPreviewContainer">
                            @if(isset($setting) && $setting->logo_toko)
                                <img src="{{ asset('storage/' . $setting->logo_toko) }}" alt="Logo Toko" class="object-contain w-full h-full p-2" id="logoPreview">
                            @else
                                <div class="text-center text-slate-400" id="logoPlaceholder">
                                    <i class="fa-solid fa-image text-5xl mb-2"></i>
                                    <p class="text-xs uppercase tracking-widest font-bold">Preview Logo</p>
                                </div>
                                <img src="" alt="Preview" class="object-contain w-full h-full p-2 hidden" id="logoPreview">
                            @endif
                        </div>

                        <input type="file" name="logo_toko" id="logoInput" accept="image/*"
                            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none text-slate-800 dark:text-white transition-colors file:mr-4 file:py-1.5 file:px-4 file:border-0 file:text-xs file:font-bold file:uppercase file:tracking-wider file:bg-slate-800 file:text-white hover:file:bg-slate-700 cursor-pointer text-xs">
                        <p class="text-[10px] text-amber-600 italic mt-2">*Format yang diizinkan: JPG, PNG, WEBP. Maksimal 2MB. Biarkan kosong jika tidak ingin mengubah.</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-5 border-t border-slate-200 dark:border-slate-700 flex justify-end">
                <button type="submit" class="px-6 py-3 bg-pos-header hover:bg-pos-active text-white border border-pos-header font-bold uppercase tracking-widest text-[11px] transition-colors focus:outline-none flex items-center shadow-sm">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <script>
        // Script untuk preview logo secara live sebelum disubmit
        document.getElementById('logoInput').addEventListener('change', function(e) {
            const reader = new FileReader();
            const placeholder = document.getElementById('logoPlaceholder');
            const preview = document.getElementById('logoPreview');

            reader.onload = function(event) {
                preview.src = event.target.result;
                preview.classList.remove('hidden');
                if(placeholder) placeholder.classList.add('hidden');
            }

            if (e.target.files[0]) {
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Tangkap Validation Error
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a',
                customClass: { popup: 'rounded-none border border-slate-300 dark:border-slate-600' }
            });
        @endif

        // Notifikasi Sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Tersimpan!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000,
                background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a',
                customClass: { popup: 'rounded-none border border-slate-300 dark:border-slate-600' }
            }).then(() => {
                // Opsional: Reload halaman agar logo di header (jika sudah dihubungkan) ikut berubah
                window.location.reload();
            });
        @endif
    </script>
</x-app-layout>
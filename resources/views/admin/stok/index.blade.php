<x-app-layout>
    <div x-data="{ isModalOpen: false }">
        
        <div class="mb-6 pb-2 border-b-2 border-slate-200 dark:border-slate-700 flex justify-between items-end">
            <div>
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white uppercase tracking-tight">Manajemen Stok</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Lacak alur masuk dan keluar barang secara real-time.</p>
            </div>
            <button @click="isModalOpen = true" class="bg-pos-header hover:bg-pos-active text-white px-4 py-2 text-sm font-medium transition-colors border border-pos-header flex items-center shadow-sm">
                <i class="fa-solid fa-right-left mr-2"></i> Update Stok Manual
            </button>
        </div>

        <div class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col mb-10">
            
            <div class="bg-slate-100 dark:bg-slate-700/50 px-4 py-3 border-b border-slate-300 dark:border-slate-700">
                <form action="{{ route('stok.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                    
                    <div class="w-full md:w-1/3">
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Cari Produk / Keterangan</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik pencarian..." 
                                class="w-full px-3 py-2 pr-10 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                            <span class="absolute right-3 top-2.5 text-slate-400"><i class="fa-solid fa-magnifying-glass"></i></span>
                        </div>
                    </div>

                    <div class="w-full md:w-1/4">
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Tipe Transaksi</label>
                        <select name="tipe" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                            <option value="all">Semua Tipe</option>
                            <option value="masuk" {{ request('tipe') == 'masuk' ? 'selected' : '' }}>Barang Masuk (+)</option>
                            <option value="keluar" {{ request('tipe') == 'keluar' ? 'selected' : '' }}>Barang Keluar (-)</option>
                        </select>
                    </div>

                    <div class="w-full md:w-1/6">
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Tampilkan</label>
                        <select name="per_page" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 Baris</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Baris</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 Baris</option>
                        </select>
                    </div>

                    <div class="w-full md:w-auto flex space-x-2">
                        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-sm transition-colors border border-slate-900">
                            Filter
                        </button>
                        @if(request()->has('search') || (request()->has('tipe') && request('tipe') != 'all'))
                        <a href="{{ route('stok.index') }}" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-sm transition-colors border border-slate-300">
                            Reset
                        </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 uppercase text-[10px] tracking-wider border-b border-slate-300 dark:border-slate-700">
                            <th class="px-4 py-3 font-bold w-12 text-center">No</th>
                            <th class="px-4 py-3 font-bold w-40">Waktu</th>
                            <th class="px-4 py-3 font-bold">Nama Produk</th>
                            <th class="px-4 py-3 font-bold text-center">Tipe</th>
                            <th class="px-4 py-3 font-bold text-center">Jumlah</th>
                            <th class="px-4 py-3 font-bold text-center">Stok Akhir</th>
                            <th class="px-4 py-3 font-bold">Oleh</th>
                            <th class="px-4 py-3 font-bold">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs text-slate-700 dark:text-slate-300">
                        @forelse ($riwayat as $index => $log)
                            <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/25">
                                <td class="px-4 py-3 text-center font-medium">{{ $riwayat->firstItem() + $index }}</td>
                                <td class="px-4 py-3">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 font-semibold uppercase tracking-tight">{{ $log->produk->nama_produk }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 font-bold uppercase text-[9px] border {{ $log->tipe === 'masuk' ? 'border-emerald-500 text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20' : 'border-red-500 text-red-600 bg-red-50 dark:bg-red-900/20' }}">
                                        {{ $log->tipe }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-sm {{ $log->tipe === 'masuk' ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $log->tipe === 'masuk' ? '+' : '-' }} {{ $log->jumlah }}
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-slate-900 dark:text-white text-sm">{{ $log->stok_sesudah }}</td>
                                <td class="px-4 py-3 italic">{{ $log->user->name }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $log->keterangan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-slate-500 uppercase tracking-widest text-[10px]">
                                    @if(request('search') || (request()->has('tipe') && request('tipe') != 'all'))
                                        Riwayat stok tidak ditemukan berdasarkan filter yang diterapkan.
                                    @else
                                        Belum ada aktivitas stok yang tercatat.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">
                {{ $riwayat->links() }}
            </div>
        </div>

        <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
            <div class="flex items-center justify-center min-h-screen px-4">
                <div x-show="isModalOpen" x-transition.scale.95 class="relative bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 w-full max-w-lg p-6 shadow-2xl">
                    <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white uppercase tracking-wider">Update Stok Manual</h3>
                        <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                    </div>

                    <form action="{{ route('stok.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Pilih Produk <span class="text-red-500">*</span></label>
                                <select name="produk_id" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach($produk as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_produk }} (Stok Saat Ini: {{ $p->stok }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Tipe Transaksi <span class="text-red-500">*</span></label>
                                    <select name="tipe" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                                        <option value="masuk">Barang Masuk (+)</option>
                                        <option value="keluar">Barang Keluar (-)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Jumlah <span class="text-red-500">*</span></label>
                                    <input type="number" name="jumlah" required min="1" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Keterangan / Alasan</label>
                                <textarea name="keterangan" rows="2" placeholder="Contoh: Barang datang dari supplier / Barang rusak" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors"></textarea>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                            <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 hover:bg-slate-300 font-bold uppercase tracking-widest text-[10px] transition-colors focus:outline-none">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-pos-header hover:bg-pos-active text-white border border-pos-header font-bold uppercase tracking-widest text-[10px] transition-colors focus:outline-none flex items-center shadow-sm">
                                <i class="fa-solid fa-check-double mr-2"></i> Proses Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        nav[role="navigation"] a, nav[role="navigation"] span { border-radius: 0 !important; }
    </style>

    <script>
        // Tangkap Validation Error jika stok keluar melebihi batas
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Update Gagal',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a',
                customClass: { popup: 'rounded-none border border-slate-300 dark:border-slate-600' }
            });
        @endif

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'STOK TERUPDATE',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000,
                background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a',
                customClass: { popup: 'rounded-none border border-slate-300 dark:border-slate-600' }
            });
        @endif
    </script>
</x-app-layout>
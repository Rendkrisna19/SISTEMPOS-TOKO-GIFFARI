<x-app-layout>
    <div x-data="{ 
        isModalOpen: false, 
        modalMode: 'add', 
        formAction: '{{ route('produk.store') }}', 
        formData: { id: '', kategori_id: '', sku: '', nama_produk: '', harga: '', stok: '', deskripsi: '' },
        
        openAddModal() {
            this.modalMode = 'add';
            this.formAction = '{{ route('produk.store') }}';
            this.formData = { id: '', kategori_id: '', sku: '', nama_produk: '', harga: '', stok: '0', deskripsi: '' };
            document.getElementById('gambar').value = ''; 
            this.isModalOpen = true;
        },
        
        openEditModal(item) {
            this.modalMode = 'edit';
            this.formAction = '/admin/produk/' + item.id;
            this.formData = { 
                id: item.id, 
                kategori_id: item.kategori_id, 
                sku: item.sku, 
                nama_produk: item.nama_produk, 
                harga: item.harga, 
                stok: item.stok, 
                deskripsi: item.deskripsi 
            };
            document.getElementById('gambar').value = ''; 
            this.isModalOpen = true;
        }
    }">

        <div class="mb-6 pb-2 border-b-2 border-slate-200 dark:border-slate-700 flex justify-between items-end">
            <div>
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white uppercase tracking-tight">Katalog Produk</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manajemen item, stok, dan harga produk toko.</p>
            </div>
            <button @click="openAddModal()" class="bg-pos-header hover:bg-pos-active text-white px-4 py-2 text-sm font-medium transition-colors shadow-sm focus:outline-none flex items-center border border-pos-header">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Produk
            </button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-6">
            <div class="bg-pos-header text-white p-4 border border-pos-active shadow-sm flex flex-col justify-between">
                <p class="text-[10px] uppercase tracking-widest font-bold opacity-80 mb-2">Total Seluruh Produk</p>
                <div class="flex justify-between items-end">
                    <p class="text-2xl font-bold">{{ $totalSemuaProduk }}</p>
                    <i class="fa-solid fa-boxes-stacked text-2xl opacity-50"></i>
                </div>
            </div>

            @foreach($kategori as $kat)
            <div class="bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 p-4 border border-slate-300 dark:border-slate-700 shadow-sm flex flex-col justify-between hover:border-pos-header transition-colors">
                <p class="text-[10px] uppercase tracking-widest font-bold text-slate-500 dark:text-slate-400 mb-2 truncate">{{ $kat->nama_kategori }}</p>
                <div class="flex justify-between items-end">
                    <p class="text-xl font-bold text-pos-header">{{ $kat->produks_count }}</p>
                    <i class="fa-solid fa-tag text-xl text-slate-300 dark:text-slate-600"></i>
                </div>
            </div>
            @endforeach
        </div>

        <div class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col mb-10">
            
            <div class="bg-slate-100 dark:bg-slate-700/50 px-4 py-3 border-b border-slate-300 dark:border-slate-700">
                <form action="{{ route('produk.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                    
                    <div class="w-full md:w-1/3">
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Cari SKU / Nama</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." 
                                class="w-full px-3 py-2 pr-10 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                            <span class="absolute right-3 top-2.5 text-slate-400"><i class="fa-solid fa-magnifying-glass"></i></span>
                        </div>
                    </div>

                    <div class="w-full md:w-1/4">
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Kategori</label>
                        <select name="kategori_id" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                            <option value="all">Semua Kategori</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-full md:w-1/6">
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Tampilkan</label>
                        <select name="per_page" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 Baris</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 Baris</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Baris</option>
                        </select>
                    </div>

                    <div class="w-full md:w-auto flex space-x-2">
                        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-sm transition-colors border border-slate-900">
                            Terapkan
                        </button>
                        @if(request()->has('search') || request()->has('kategori_id'))
                        <a href="{{ route('produk.index') }}" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-sm transition-colors border border-slate-300">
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
                            <th class="px-4 py-3 font-semibold w-12 text-center">No</th>
                            <th class="px-4 py-3 font-semibold w-16 text-center">Img</th>
                            <th class="px-4 py-3 font-semibold">SKU / Nama Produk</th>
                            <th class="px-4 py-3 font-semibold text-center">Kategori</th>
                            <th class="px-4 py-3 font-semibold text-right">Harga</th>
                            <th class="px-4 py-3 font-semibold text-center w-20">Stok</th>
                            <th class="px-4 py-3 font-semibold w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-700 dark:text-slate-300">
                        @forelse ($produk as $index => $item)
                            <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/25 transition-colors">
                                <td class="px-4 py-3 text-center text-xs font-medium">{{ $produk->firstItem() + $index }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="w-10 h-10 object-cover border border-slate-300 dark:border-slate-600 bg-white">
                                    @else
                                        <div class="w-10 h-10 bg-slate-100 dark:bg-slate-700 border border-slate-300 dark:border-slate-600 flex items-center justify-center text-slate-400">
                                            <i class="fa-solid fa-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $item->nama_produk }}</div>
                                    <div class="text-[10px] uppercase font-semibold text-pos-header">{{ $item->sku }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600">
                                        {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-slate-900 dark:text-white">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs font-bold border {{ $item->stok > 5 ? 'border-emerald-500 text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20' : 'border-red-500 text-red-600 bg-red-50 dark:bg-red-900/20' }}">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <button @click="openEditModal({{ json_encode($item) }})" class="text-amber-500 hover:text-amber-700 focus:outline-none" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    
                                    <form action="{{ route('produk.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $item->id }})" class="text-red-500 hover:text-red-700 focus:outline-none" title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-500 dark:text-slate-400">
                                    @if(request('search') || request('kategori_id'))
                                        Produk tidak ditemukan berdasarkan filter yang diterapkan.
                                    @else
                                        Belum ada data produk di katalog.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">
                {{ $produk->links() }}
            </div>
        </div>

        <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <div x-show="isModalOpen" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative inline-block w-full max-w-2xl p-6 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-slate-800 shadow-2xl border border-slate-300 dark:border-slate-700 sm:my-8"
                     @click.away="isModalOpen = false">
                    
                    <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white uppercase tracking-wider" x-text="modalMode === 'add' ? 'Tambah Produk' : 'Edit Produk'"></h3>
                        <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 focus:outline-none">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>

                    <form :action="formAction" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" :value="modalMode === 'edit' ? 'PUT' : 'POST'">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Nama Produk <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_produk" x-model="formData.nama_produk" required autocomplete="off"
                                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white transition-colors text-sm">
                                </div>
                                
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">SKU / Barcode <span class="text-red-500">*</span></label>
                                    <input type="text" name="sku" x-model="formData.sku" required autocomplete="off"
                                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white transition-colors text-sm">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Kategori <span class="text-red-500">*</span></label>
                                    <select name="kategori_id" x-model="formData.kategori_id" required
                                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white transition-colors text-sm">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategori as $kat)
                                            <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Harga (Rp) <span class="text-red-500">*</span></label>
                                        <input type="number" name="harga" x-model="formData.harga" required min="0"
                                            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white transition-colors text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Stok Awal <span class="text-red-500">*</span></label>
                                        <input type="number" name="stok" x-model="formData.stok" required min="0"
                                            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white transition-colors text-sm">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Gambar Produk</label>
                                    <input type="file" name="gambar" id="gambar" accept="image/*"
                                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none text-slate-800 dark:text-white transition-colors file:mr-4 file:py-1 file:px-3 file:border-0 file:text-xs file:font-bold file:uppercase file:tracking-wider file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 cursor-pointer text-xs">
                                    <p class="text-[10px] text-amber-600 italic mt-1">*Kosongkan jika tidak ingin mengubah gambar.</p>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Deskripsi</label>
                                    <textarea name="deskripsi" x-model="formData.deskripsi" rows="2" 
                                        class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white transition-colors text-sm"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                            <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 hover:bg-slate-300 font-bold uppercase tracking-widest text-[10px] transition-colors focus:outline-none">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-pos-header hover:bg-pos-active text-white border border-pos-header font-bold uppercase tracking-widest text-[10px] transition-colors focus:outline-none flex items-center shadow-sm">
                                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Data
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
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a',
                customClass: { popup: 'rounded-none border border-slate-300 dark:border-slate-600' }
            });
        @endif

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000,
                background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a',
                customClass: { popup: 'rounded-none border border-slate-300 dark:border-slate-600' }
            });
        @endif

        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Produk?',
                text: "Semua data termasuk gambar akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a',
                customClass: { 
                    popup: 'rounded-none border border-slate-300 dark:border-slate-600',
                    confirmButton: 'rounded-none',
                    cancelButton: 'rounded-none'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
</x-app-layout>
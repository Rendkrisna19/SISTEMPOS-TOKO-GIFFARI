<x-app-layout>
    <div x-data="{ 
        isModalOpen: false, 
        modalMode: 'add', 
        formAction: '{{ route('kategori.store') }}', 
        formData: { id: '', nama_kategori: '', deskripsi: '' },
        
        openAddModal() {
            this.modalMode = 'add';
            this.formAction = '{{ route('kategori.store') }}';
            this.formData = { id: '', nama_kategori: '', deskripsi: '' };
            this.isModalOpen = true;
        },
        
        openEditModal(item) {
            this.modalMode = 'edit';
            this.formAction = '/admin/kategori/' + item.id;
            this.formData = { id: item.id, nama_kategori: item.nama_kategori, deskripsi: item.deskripsi };
            this.isModalOpen = true;
        }
    }">

        <div class="mb-6 pb-2 border-b-2 border-slate-200 dark:border-slate-700 flex justify-between items-end">
            <div>
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white uppercase">Manajemen Kategori</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola data kategori produk toko Anda.</p>
            </div>
            <button @click="openAddModal()" class="bg-pos-header hover:bg-pos-active text-white px-4 py-2 text-sm font-medium transition-colors shadow-sm focus:outline-none flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Kategori
            </button>
        </div>

        <div class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col mb-10">
            
            <div class="bg-slate-100 dark:bg-slate-700/50 px-4 py-3 border-b border-slate-300 dark:border-slate-700 flex flex-col sm:flex-row justify-between items-center gap-4">
                <form action="{{ route('kategori.index') }}" method="GET" class="w-full sm:w-1/2 lg:w-1/3 flex relative">
                    <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori..."
                           class="w-full px-4 py-2 pr-10 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                    <button type="submit" class="absolute right-0 top-0 bottom-0 px-3 text-slate-400 hover:text-pos-header">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                <form action="{{ route('kategori.index') }}" method="GET" class="flex items-center text-sm w-full sm:w-auto justify-end">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <label class="mr-2 text-slate-600 dark:text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Tampilkan:</label>
                    <select name="per_page" onchange="this.form.submit()" class="px-2 py-1.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 outline-none dark:text-white text-xs font-bold cursor-pointer transition-colors hover:border-pos-header focus:border-pos-header">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 Baris</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 Baris</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Baris</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 Baris</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 uppercase text-xs tracking-wider border-b border-slate-300 dark:border-slate-700">
                            <th class="px-4 py-3 font-semibold w-16 text-center">No</th>
                            <th class="px-4 py-3 font-semibold">Nama Kategori</th>
                            <th class="px-4 py-3 font-semibold">Deskripsi</th>
                            <th class="px-4 py-3 font-semibold w-32 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-700 dark:text-slate-300">
                        @forelse ($kategori as $index => $item)
                            <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/25 transition-colors">
                                <td class="px-4 py-3 text-center">{{ $kategori->firstItem() + $index }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">{{ $item->nama_kategori }}</td>
                                <td class="px-4 py-3">{{ $item->deskripsi ?? '-' }}</td>
                                <td class="px-4 py-3 text-center space-x-2 flex justify-center">
                                    <button @click="openEditModal({{ json_encode($item) }})" class="text-amber-500 hover:text-amber-700 focus:outline-none" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    
                                    <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}" class="inline-block m-0">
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
                                <td colspan="4" class="px-4 py-10 text-center text-slate-500 dark:text-slate-400">
                                    @if(request('search'))
                                        Kategori dengan kata kunci "<span class="font-bold">{{ request('search') }}</span>" tidak ditemukan.
                                    @else
                                        Belum ada data kategori.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">
                {{ $kategori->links() }}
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
                     class="relative inline-block w-full max-w-md p-6 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-slate-800 shadow-xl border border-slate-300 dark:border-slate-700 sm:my-8"
                     @click.away="isModalOpen = false">
                    
                    <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white uppercase tracking-wider" x-text="modalMode === 'add' ? 'Tambah Kategori' : 'Edit Kategori'"></h3>
                        <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 focus:outline-none">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>

                    <form :action="formAction" method="POST">
                        @csrf
                        <input type="hidden" name="_method" :value="modalMode === 'edit' ? 'PUT' : 'POST'">

                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Nama Kategori <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_kategori" x-model="formData.nama_kategori" required autocomplete="off"
                                    class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white text-sm transition-colors">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Deskripsi (Opsional)</label>
                                <textarea name="deskripsi" x-model="formData.deskripsi" rows="3" 
                                    class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white text-sm transition-colors"></textarea>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                            <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 hover:bg-slate-300 font-bold uppercase text-[10px] tracking-wider transition-colors focus:outline-none">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-pos-header hover:bg-pos-active border border-pos-header text-white font-bold uppercase text-[10px] tracking-wider transition-colors focus:outline-none flex items-center shadow-sm">
                                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan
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
                title: 'Hapus Kategori?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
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
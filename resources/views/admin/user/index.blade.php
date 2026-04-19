<x-app-layout>
    <div x-data="{ 
        isModalOpen: false, 
        modalMode: 'add', 
        formAction: '{{ route('user.store') }}', 
        formData: { id: '', name: '', email: '', role: 'kasir' },
        
        openAddModal() {
            this.modalMode = 'add';
            this.formAction = '{{ route('user.store') }}';
            this.formData = { id: '', name: '', email: '', role: 'kasir' };
            this.isModalOpen = true;
        },
        
        openEditModal(item) {
            this.modalMode = 'edit';
            this.formAction = '/admin/user/' + item.id;
            this.formData = { id: item.id, name: item.name, email: item.email, role: item.role };
            this.isModalOpen = true;
        }
    }">

        <div class="mb-6 pb-2 border-b-2 border-slate-200 dark:border-slate-700 flex justify-between items-end">
            <div>
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white uppercase tracking-tight">Manajemen Pengguna</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola akses Admin dan Kasir.</p>
            </div>
            <button @click="openAddModal()" class="bg-pos-header hover:bg-pos-active text-white px-4 py-2 text-sm font-medium transition-colors border border-pos-header shadow-sm focus:outline-none flex items-center">
                <i class="fa-solid fa-user-plus mr-2"></i> Tambah Pengguna
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white dark:bg-slate-800 p-4 border border-slate-300 dark:border-slate-700 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-slate-500 dark:text-slate-400 mb-1">Total Pengguna</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $totalUser }} <span class="text-xs font-normal text-slate-500">Akun</span></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-users text-xl"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-4 border border-slate-300 dark:border-slate-700 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-purple-500 dark:text-purple-400 mb-1">Administrator</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $totalAdmin }} <span class="text-xs font-normal text-slate-500">Admin</span></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 flex items-center justify-center">
                    <i class="fa-solid fa-user-shield text-xl"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-4 border border-slate-300 dark:border-slate-700 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-emerald-500 dark:text-emerald-400 mb-1">Staff Kasir</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $totalKasir }} <span class="text-xs font-normal text-slate-500">Kasir</span></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 flex items-center justify-center">
                    <i class="fa-solid fa-cash-register text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col mb-10">
            
            <div class="bg-slate-100 dark:bg-slate-700/50 px-4 py-3 border-b border-slate-300 dark:border-slate-700">
                <form action="{{ route('user.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                    
                    <div class="w-full md:w-1/3">
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Cari Nama / Email</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengguna..." 
                                class="w-full px-3 py-2 pr-10 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                            <span class="absolute right-3 top-2.5 text-slate-400"><i class="fa-solid fa-magnifying-glass"></i></span>
                        </div>
                    </div>

                    <div class="w-full md:w-1/4">
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Filter Role</label>
                        <select name="role" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm transition-colors">
                            <option value="all">Semua Role</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                            <option value="kasir" {{ request('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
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
                            Filter
                        </button>
                        @if(request()->has('search') || (request()->has('role') && request('role') != 'all'))
                        <a href="{{ route('user.index') }}" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-sm transition-colors border border-slate-300">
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
                            <th class="px-4 py-3 font-semibold w-16 text-center">No</th>
                            <th class="px-4 py-3 font-semibold">Nama Lengkap</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold text-center w-32">Role</th>
                            <th class="px-4 py-3 font-semibold w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-700 dark:text-slate-300">
                        @forelse ($users as $index => $item)
                            <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/25 transition-colors">
                                <td class="px-4 py-3 text-center">{{ $users->firstItem() + $index }}</td>
                                
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($item->name) }}&background=e2e8f0&color=475569" class="w-8 h-8 rounded-full mr-3 border border-slate-300" alt="Avatar">
                                        <span class="font-bold text-slate-900 dark:text-white">{{ $item->name }}</span>
                                    </div>
                                </td>
                                
                                <td class="px-4 py-3">{{ $item->email }}</td>
                                
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-[9px] font-bold uppercase tracking-widest border {{ $item->role === 'admin' ? 'border-purple-500 text-purple-600 bg-purple-50 dark:bg-purple-900/20' : 'border-emerald-500 text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20' }}">
                                        {{ $item->role }}
                                    </span>
                                </td>
                                
                                <td class="px-4 py-3 text-center space-x-2 flex justify-center items-center">
                                    <button @click="openEditModal({{ json_encode($item) }})" class="text-amber-500 hover:text-amber-700 focus:outline-none" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    
                                    @if(auth()->id() !== $item->id)
                                    <form action="{{ route('user.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}" class="inline-block m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $item->id }})" class="text-red-500 hover:text-red-700 focus:outline-none" title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-slate-300 dark:text-slate-600 cursor-not-allowed" title="Ini Anda"><i class="fa-solid fa-user-shield"></i></span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-slate-500 uppercase tracking-widest text-[10px] font-bold">
                                    @if(request('search') || request('role'))
                                        Pengguna tidak ditemukan berdasarkan filter.
                                    @else
                                        Belum ada data pengguna.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">
                {{ $users->links() }}
            </div>
        </div>

        <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <div x-show="isModalOpen" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative inline-block w-full max-w-md p-6 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-slate-800 shadow-2xl border border-slate-300 dark:border-slate-700 sm:my-8"
                     @click.away="isModalOpen = false">
                    
                    <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white uppercase tracking-wider" x-text="modalMode === 'add' ? 'Tambah Pengguna' : 'Edit Pengguna'"></h3>
                        <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 focus:outline-none">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>

                    <form :action="formAction" method="POST">
                        @csrf
                        <input type="hidden" name="_method" :value="modalMode === 'edit' ? 'PUT' : 'POST'">

                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="name" x-model="formData.name" required autocomplete="off"
                                    class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white text-sm transition-colors">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Email Login <span class="text-red-500">*</span></label>
                                <input type="email" name="email" x-model="formData.email" required autocomplete="off"
                                    class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white text-sm transition-colors">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Role Sistem <span class="text-red-500">*</span></label>
                                <select name="role" x-model="formData.role" required
                                    class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white text-sm transition-colors">
                                    <option value="kasir">Kasir</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Password <span x-show="modalMode === 'add'" class="text-red-500">*</span></label>
                                <input type="password" name="password" :required="modalMode === 'add'" autocomplete="new-password"
                                    class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:outline-none focus:border-pos-header dark:focus:border-pos-header text-slate-800 dark:text-white text-sm transition-colors">
                                <p x-show="modalMode === 'edit'" class="text-[10px] text-amber-600 mt-1 italic">*Kosongkan jika tidak ingin mengubah password.</p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                            <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 hover:bg-slate-300 font-bold uppercase text-[10px] tracking-wider transition-colors focus:outline-none">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-pos-header hover:bg-pos-active border border-pos-header text-white font-bold uppercase text-[10px] tracking-wider transition-colors focus:outline-none flex items-center shadow-sm">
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
        // Tangkap Validation Error dari Laravel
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

        @if($errors->has('error'))
            Swal.fire({
                icon: 'error',
                title: 'Ditolak',
                text: "{{ $errors->first('error') }}",
                background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a',
                customClass: { popup: 'rounded-none border border-slate-300 dark:border-slate-600' }
            });
        @endif

        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Akses?',
                text: "Pengguna tidak akan bisa login lagi ke sistem!",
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
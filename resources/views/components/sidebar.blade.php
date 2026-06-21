<div x-show="sidebarExpanded" 
     @click="sidebarExpanded = false" 
     x-transition.opacity 
     class="fixed inset-0 bg-slate-900/60 z-30 md:hidden backdrop-blur-sm" 
     style="display: none;">
</div>

<aside :class="sidebarExpanded ? 'translate-x-0 w-60' : '-translate-x-full md:translate-x-0 md:w-16'" 
       class="bg-pos-sidebar text-white flex flex-col h-full transition-all duration-300 ease-in-out z-40 shadow-xl md:shadow-inner overflow-hidden absolute md:relative">
    
    <nav class="flex-1 py-4 overflow-y-auto overflow-x-hidden space-y-1">
        
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center px-4 py-3 whitespace-nowrap overflow-hidden transition-colors border-l-4 {{ request()->routeIs('admin.dashboard') ? 'bg-pos-active border-white text-white' : 'border-transparent text-blue-100 hover:bg-pos-active hover:text-white hover:border-blue-300' }}" 
           title="Dashboard">
            <i class="fa-solid fa-gauge-high w-6 text-center text-lg"></i>
            <span x-show="sidebarExpanded" x-transition.opacity.duration.300ms class="ml-3 font-medium text-sm">Dashboard</span>
        </a>

        @if(auth()->user()->role === 'kasir')
        <a href="{{ route('kasir.index') }}" 
           class="flex items-center px-4 py-3 whitespace-nowrap overflow-hidden transition-colors border-l-4 {{ request()->routeIs('kasir.*') ? 'bg-pos-active border-white text-white' : 'border-transparent text-blue-100 hover:bg-pos-active hover:text-white hover:border-blue-300' }}" 
           title="Transaksi Kasir">
            <i class="fa-solid fa-cart-shopping w-6 text-center text-lg"></i>
            <span x-show="sidebarExpanded" x-transition.opacity.duration.300ms class="ml-3 font-medium text-sm">Transaksi Kasir</span>
        </a>
        @endif

        @if(auth()->user()->role === 'admin')
            <div class="px-4 py-2 mt-4 mb-1 border-b border-blue-400/30" x-show="sidebarExpanded">
                <span class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Master Data</span>
            </div>

            <a href="{{ route('kategori.index') }}" 
               class="flex items-center px-4 py-3 whitespace-nowrap overflow-hidden transition-colors border-l-4 {{ request()->routeIs('kategori.*') ? 'bg-pos-active border-white text-white' : 'border-transparent text-blue-100 hover:bg-pos-active hover:text-white hover:border-blue-300' }}" 
               title="Manajemen Kategori">
                <i class="fa-solid fa-layer-group w-6 text-center text-lg"></i>
                <span x-show="sidebarExpanded" x-transition.opacity.duration.300ms class="ml-3 font-medium text-sm">Manajemen Kategori</span>
            </a>

            <a href="{{ route('produk.index') }}" 
               class="flex items-center px-4 py-3 whitespace-nowrap overflow-hidden transition-colors border-l-4 {{ request()->routeIs('produk.*') ? 'bg-pos-active border-white text-white' : 'border-transparent text-blue-100 hover:bg-pos-active hover:text-white hover:border-blue-300' }}" 
               title="Manajemen Produk">
                <i class="fa-solid fa-tags w-6 text-center text-lg"></i>
                <span x-show="sidebarExpanded" x-transition.opacity.duration.300ms class="ml-3 font-medium text-sm">Manajemen Produk</span>
            </a>

            <a href="{{ route('stok.index') }}" 
               class="flex items-center px-4 py-3 whitespace-nowrap overflow-hidden transition-colors border-l-4 {{ request()->routeIs('stok.*') ? 'bg-pos-active border-white text-white' : 'border-transparent text-blue-100 hover:bg-pos-active hover:text-white hover:border-blue-300' }}" 
               title="Manajemen Stok">
                <i class="fa-solid fa-boxes-stacked w-6 text-center text-lg"></i>
                <span x-show="sidebarExpanded" x-transition.opacity.duration.300ms class="ml-3 font-medium text-sm">Manajemen Stok</span>
            </a>
        @endif

        <div class="px-4 py-2 mt-4 mb-1 border-b border-blue-400/30" x-show="sidebarExpanded">
            <span class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Administrasi & Laporan</span>
        </div>

        <a href="{{ route('laporan.index') }}" 
           class="flex items-center px-4 py-3 whitespace-nowrap overflow-hidden transition-colors border-l-4 {{ request()->routeIs('laporan.*') ? 'bg-pos-active border-white text-white' : 'border-transparent text-blue-100 hover:bg-pos-active hover:text-white hover:border-blue-300' }}" 
           title="Laporan Penjualan">
            <i class="fa-solid fa-chart-line w-6 text-center text-lg"></i>
            <span x-show="sidebarExpanded" x-transition.opacity.duration.300ms class="ml-3 font-medium text-sm">Laporan Penjualan</span>
        </a>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('user.index') }}" 
               class="flex items-center px-4 py-3 whitespace-nowrap overflow-hidden transition-colors border-l-4 {{ request()->routeIs('user.*') ? 'bg-pos-active border-white text-white' : 'border-transparent text-blue-100 hover:bg-pos-active hover:text-white hover:border-blue-300' }}" 
               title="Manajemen Pengguna">
                <i class="fa-solid fa-users-gear w-6 text-center text-lg"></i>
                <span x-show="sidebarExpanded" x-transition.opacity.duration.300ms class="ml-3 font-medium text-sm">Manajemen Pengguna</span>
            </a>

            <a href="{{ route('setting.index') }}" 
               class="flex items-center px-4 py-3 whitespace-nowrap overflow-hidden transition-colors border-l-4 border-transparent text-blue-100 hover:bg-pos-active hover:text-white hover:border-blue-300" 
               title="Pengaturan Sistem">
                <i class="fa-solid fa-gears w-6 text-center text-lg"></i>
                <span x-show="sidebarExpanded" x-transition.opacity.duration.300ms class="ml-3 font-medium text-sm">Pengaturan Sistem</span>
            </a>
        @endif
    </nav>

    <div class="mt-auto border-t border-blue-400/50">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center w-full px-4 py-4 text-red-100 bg-red-600/20 hover:bg-red-600 hover:text-white transition-all overflow-hidden whitespace-nowrap" title="Logout">
                <i class="fa-solid fa-right-from-bracket w-6 text-center text-lg"></i>
                <span x-show="sidebarExpanded" x-transition.opacity.duration.300ms class="ml-3 font-bold text-sm uppercase tracking-wider">Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>
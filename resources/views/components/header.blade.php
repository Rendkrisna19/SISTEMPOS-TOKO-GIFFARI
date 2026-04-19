@php
    // Ambil data pengaturan dinamis dari database
    $appSetting = \App\Models\Setting::first();
    $namaToko = $appSetting->nama_toko ?? 'GIFFARI POS';
    $logoToko = $appSetting->logo_toko ?? null;
@endphp

<header class="bg-pos-header text-white flex items-center justify-between px-4 py-3 shadow-md z-20 relative">
    
    <div class="flex items-center gap-4">
        
        <button @click="sidebarExpanded = !sidebarExpanded" 
                class="text-white hover:bg-pos-active p-2 transition-colors focus:outline-none border border-transparent hover:border-white/20 flex items-center justify-center">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>

        <div class="flex items-center gap-3">
            @if($logoToko)
                <img src="{{ asset('storage/' . $logoToko) }}" alt="Logo" class="h-8 w-8 object-contain bg-white/90 p-0.5 shadow-sm">
            @else
                <i class="fa-solid fa-infinity text-2xl"></i>
            @endif
            
            <h1 class="text-lg font-bold tracking-widest whitespace-nowrap hidden sm:block uppercase">
                {{ $namaToko }}
            </h1>
        </div>
        
    </div>

    <div class="flex items-center space-x-1 sm:space-x-3">
        
        <button @click="darkMode = !darkMode; localStorage.setItem('dark', darkMode)" 
                class="p-2 hover:bg-pos-active transition-colors text-white border border-transparent hover:border-white/20 focus:outline-none">
            <i class="fa-solid fa-moon text-lg" x-show="!darkMode"></i>
            <i class="fa-solid fa-sun text-lg text-yellow-300" x-show="darkMode" x-cloak></i>
        </button>

        <div class="relative" x-data="{ dropdownOpen: false }">
            <button @click="dropdownOpen = !dropdownOpen" 
                    class="flex items-center space-x-2 hover:bg-pos-active px-3 py-2 transition-colors focus:outline-none border border-transparent hover:border-white/20">
                <i class="fa-solid fa-user text-sm"></i>
                <span class="text-sm font-bold tracking-wider hidden sm:block uppercase">{{ auth()->user()->name }}</span>
                <i class="fa-solid fa-caret-down text-xs ml-1"></i>
            </button>

            <div x-show="dropdownOpen" 
                 @click.away="dropdownOpen = false" 
                 x-transition.opacity 
                 class="absolute right-0 mt-2 w-56 bg-white border border-slate-300 shadow-xl dark:bg-slate-800 dark:border-slate-700 z-50 rounded-none"
                 style="display: none;">
                
                <div class="px-4 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                    <p class="text-sm font-bold text-slate-800 dark:text-white uppercase truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold tracking-widest uppercase mt-1">Role: <span class="{{ auth()->user()->role === 'admin' ? 'text-purple-500' : 'text-emerald-500' }}">{{ auth()->user()->role }}</span></p>
                </div>
                
                <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-3 text-xs font-bold tracking-widest uppercase text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors focus:outline-none">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i> Keluar Sistem
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
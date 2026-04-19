@php
    // Ambil data pengaturan dinamis dari database
    $appSetting = \App\Models\Setting::first();
    $namaToko = $appSetting->nama_toko ?? config('app.name', 'Giffari Store POS');
    $logoToko = $appSetting->logo_toko ?? null;
@endphp

<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('dark') === 'true', sidebarExpanded: true }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>{{ $namaToko }}</title>
    
    @if($logoToko)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $logoToko) }}">
    @else
        <link rel="icon" type="image/png" href="https://ui-avatars.com/api/?name={{ urlencode($namaToko) }}&background=3498db&color=fff&rounded=true">
    @endif
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        pos: {
                            header: '#3498db',
                            sidebar: '#2980b9',
                            active: '#1f618d',
                            bg: '#f4f6f8'
                        }
                    },
                    fontFamily: { poppins: ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>
    <style> 
        body { font-family: 'Poppins', sans-serif; } 
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; }
        
        /* Pastikan background putih murni saat dicetak */
        @media print {
            body { background-color: #fff !important; color: #000 !important; }
        }
    </style>
</head>
<body class="bg-pos-bg dark:bg-slate-900 text-slate-800 dark:text-slate-200 flex flex-col h-screen overflow-hidden transition-colors duration-300 print:h-auto print:overflow-visible print:block">
    
    <div class="print:hidden">
        @include('components.header')
    </div>

    <div class="flex flex-1 overflow-hidden print:block print:overflow-visible relative">
        
        <div class="print:hidden h-full">
            @include('components.sidebar')
        </div>

        <main class="flex-1 overflow-y-auto p-4 md:p-6 print:p-0 print:overflow-visible print:block">
            {{ $slot }}
        </main>
    </div>

</body>
</html>
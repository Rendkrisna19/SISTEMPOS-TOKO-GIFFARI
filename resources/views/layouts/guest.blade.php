@php
    // Ambil data pengaturan dinamis dari database
    $appSetting = \App\Models\Setting::first();
    $namaToko = $appSetting->nama_toko ?? config('app.name', 'Giffari Store POS');
    $logoToko = $appSetting->logo_toko ?? null;
@endphp

<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('dark') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>{{ $namaToko }}</title>
    
    @if($logoToko)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $logoToko) }}">
    @else
        <link rel="icon" type="image/png" href="https://ui-avatars.com/api/?name={{ urlencode($namaToko) }}&background=3b82f6&color=fff&rounded=true">
    @endif
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6', // Biru Utama
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                        base: {
                            light: '#ffffff',
                            dark: '#0f172a',
                        }
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-primary-50 dark:bg-base-dark transition-colors duration-300">
    
    <div class="fixed top-5 right-5 z-50">
        <button @click="darkMode = !darkMode; localStorage.setItem('dark', darkMode)" 
                class="px-4 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-md text-primary-500 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors focus:outline-none rounded-none">
            <i class="fa-solid fa-moon text-lg" x-show="!darkMode"></i>
            <i class="fa-solid fa-sun text-lg text-yellow-400" x-show="darkMode" x-cloak></i>
        </button>
    </div>

    <main>
        {{ $slot }}
    </main>
</body>
</html>
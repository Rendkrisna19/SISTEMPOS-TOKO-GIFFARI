<x-guest-layout>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

    <style>
        .bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 10s infinite ease-in-out;
            pointer-events: none;
        }
        @keyframes float {
            0% { transform: translateY(0) scale(1); opacity: 0; }
            50% { opacity: 0.5; }
            100% { transform: translateY(-100vh) scale(1.5); opacity: 0; }
        }
    </style>

    <div class="min-h-screen flex items-center justify-center bg-blue-600 relative overflow-hidden px-4">
        
        <div class="absolute inset-0 z-0">
            <div class="bubble w-20 h-20 left-10 bottom-[-10%] animate-[float_12s_infinite_ease-in-out]"></div>
            <div class="bubble w-32 h-32 left-[30%] bottom-[-20%] animate-[float_15s_infinite_ease-in-out_2s]"></div>
            <div class="bubble w-16 h-16 left-[60%] bottom-[-5%] animate-[float_10s_infinite_ease-in-out_4s]"></div>
            <div class="bubble w-40 h-40 left-[80%] bottom-[-30%] animate-[float_18s_infinite_ease-in-out_1s]"></div>
            <div class="bubble w-24 h-24 left-[15%] bottom-[-15%] animate-[float_14s_infinite_ease-in-out_5s]"></div>
        </div>

        <div class="w-full max-w-5xl bg-white dark:bg-slate-800 shadow-2xl rounded-3xl overflow-hidden flex flex-col md:flex-row z-10 relative">
            
            <div class="w-full md:w-1/2 p-8 md:p-12 lg:p-16 flex flex-col justify-center bg-blue-50 dark:bg-slate-900" x-data="{ showPassword: false }">
                
                <div class="text-center mb-8">
                    @if(isset($setting) && $setting->logo_toko)
                        <img src="{{ asset('storage/' . $setting->logo_toko) }}" alt="Logo" class="w-20 h-20 object-contain mx-auto mb-4 bg-white rounded-2xl p-2 shadow-sm">
                    @else
                        <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fa-solid fa-infinity text-3xl text-white"></i>
                        </div>
                    @endif
                    <h1 class="text-3xl font-black text-slate-800 dark:text-white uppercase tracking-widest">{{ $setting->nama_toko ?? 'POS SYSTEM' }}</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-widest mt-2">Selamat Datang Kembali</p>
                </div>

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="space-y-5">
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="off"
                                   class="w-full px-4 py-3 bg-white dark:bg-slate-800 border {{ $errors->has('email') ? 'border-red-500' : 'border-slate-300 dark:border-slate-700' }} rounded-xl focus:border-blue-500 focus:ring-0 text-slate-900 dark:text-white transition-all outline-none"
                                   placeholder="contoh: admin@toko.com">
                            @error('email')
                                <p class="text-red-500 text-[10px] mt-1 italic font-semibold">*{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-widest">Kata Sandi</label>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'" name="password" required 
                                       class="w-full px-4 py-3 pr-12 bg-white dark:bg-slate-800 border {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300 dark:border-slate-700' }} rounded-xl focus:border-blue-500 focus:ring-0 text-slate-900 dark:text-white transition-all outline-none"
                                       placeholder="••••••••">
                                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 px-4 text-slate-400 hover:text-blue-500 focus:outline-none">
                                    <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-red-500 text-[10px] mt-1 italic font-semibold">*{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" 
                            class="w-full mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold uppercase tracking-widest text-xs py-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all active:scale-95 flex justify-center items-center focus:outline-none">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="mt-8 text-center text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    &copy; {{ date('Y') }} {{ $setting->nama_toko ?? 'POS System' }}.
                </div>
            </div>

            <div class="hidden md:flex w-1/2 bg-blue-600 items-center justify-center relative overflow-hidden p-8">
                <div class="absolute top-[-10%] right-[-10%] w-64 h-64 border-[20px] border-white/10 rounded-full"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-48 h-48 border-[15px] border-white/10 rounded-full"></div>
                
                <div class="w-full h-full flex flex-col items-center justify-center text-center text-white z-10">
                    <lottie-player src="{{ asset('lootties/register.json') }}" 
                                   background="transparent" speed="1" style="width: 350px; height: 350px;" loop autoplay>
                    </lottie-player>
                    
                    <h2 class="text-2xl font-black uppercase tracking-widest mt-6">Kelola Toko Lebih Mudah</h2>
                    <p class="text-blue-100 text-sm mt-2 max-w-sm">Sistem Point of Sale yang cepat, responsif, dan siap membantu pencatatan bisnis Anda.</p>
                </div>
            </div>

        </div>
    </div>
</x-guest-layout>
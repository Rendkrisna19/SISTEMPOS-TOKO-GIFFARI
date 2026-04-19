<x-app-layout>
    <div class="mb-6 pb-2 border-b-2 border-slate-200 dark:border-slate-700 flex justify-between items-end">
        <h2 class="text-2xl font-semibold text-slate-800 dark:text-white uppercase tracking-tight">Dashboard Overview</h2>
        <span class="text-sm font-bold text-slate-500 dark:text-slate-400 bg-slate-200 dark:bg-slate-700 px-3 py-1 border border-slate-300 dark:border-slate-600">Periode: {{ date('F Y') }}</span>
    </div>

    <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-center p-4 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm transition-transform hover:-translate-y-1">
            <div class="p-3 mr-4 bg-blue-100 text-pos-header dark:bg-slate-700 dark:text-blue-400 border border-blue-200 dark:border-slate-600">
                <i class="fa-solid fa-rupiah-sign text-xl w-6 text-center"></i>
            </div>
            <div>
                <p class="mb-1 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pendapatan Bulan Ini</p>
                <p class="text-xl font-black text-slate-800 dark:text-white">Rp {{ number_format($stats['pendapatan'] ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm transition-transform hover:-translate-y-1">
            <div class="p-3 mr-4 bg-emerald-100 text-emerald-600 dark:bg-slate-700 dark:text-emerald-400 border border-emerald-200 dark:border-slate-600">
                <i class="fa-solid fa-receipt text-xl w-6 text-center"></i>
            </div>
            <div>
                <p class="mb-1 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Transaksi Bulan Ini</p>
                <p class="text-xl font-black text-slate-800 dark:text-white">{{ $stats['transaksi'] ?? 0 }}</p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm transition-transform hover:-translate-y-1">
            <div class="p-3 mr-4 bg-amber-100 text-amber-600 dark:bg-slate-700 dark:text-amber-400 border border-amber-200 dark:border-slate-600">
                <i class="fa-solid fa-triangle-exclamation text-xl w-6 text-center"></i>
            </div>
            <div>
                <p class="mb-1 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Stok Menipis (<= 5)</p>
                <p class="text-xl font-black text-slate-800 dark:text-white">{{ $stats['stok_menipis'] ?? 0 }}</p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm transition-transform hover:-translate-y-1">
            <div class="p-3 mr-4 bg-purple-100 text-purple-600 dark:bg-slate-700 dark:text-purple-400 border border-purple-200 dark:border-slate-600">
                <i class="fa-solid fa-box-open text-xl w-6 text-center"></i>
            </div>
            <div>
                <p class="mb-1 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Produk Aktif</p>
                <p class="text-xl font-black text-slate-800 dark:text-white">{{ $stats['total_produk'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <div class="xl:col-span-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm">
            <div class="bg-slate-100 dark:bg-slate-700/50 px-4 py-3 border-b border-slate-300 dark:border-slate-700">
                <h3 class="font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider text-xs">Grafik Pendapatan Tahun {{ date('Y') }}</h3>
            </div>
            <div class="p-4 relative h-72">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm flex flex-col">
            <div class="bg-slate-100 dark:bg-slate-700/50 px-4 py-3 border-b border-slate-300 dark:border-slate-700 flex justify-between items-center">
                <h3 class="font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider text-xs">Aktivitas Kasir Terbaru</h3>
                <a href="{{ route('laporan.index') }}" class="text-[10px] uppercase font-bold text-pos-header hover:underline bg-blue-50 dark:bg-slate-900 border border-pos-header px-2 py-1">Lihat Laporan</a>
            </div>
            <div class="p-4 flex-1 overflow-y-auto space-y-3">
                
                @forelse ($transaksiTerakhir as $trx)
                <div class="flex items-center justify-between pb-3 border-b border-dashed border-slate-200 dark:border-slate-700 last:border-0 last:pb-0">
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $trx->invoice }}</p>
                        <p class="text-[10px] uppercase font-semibold text-slate-500 dark:text-slate-400 mt-1">
                            <i class="fa-regular fa-clock mr-1"></i> {{ $trx->created_at->format('d M, H:i') }} WIB 
                            <br><i class="fa-regular fa-user mr-1 mt-1"></i> {{ $trx->user->name }}
                        </p>
                    </div>
                    <span class="text-sm font-black text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 px-2 py-1">
                        Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                    </span>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-10 opacity-50">
                    <i class="fa-solid fa-receipt text-4xl text-slate-400 mb-3"></i>
                    <p class="text-xs text-slate-500 uppercase tracking-widest font-bold">Belum ada transaksi.</p>
                </div>
                @endforelse

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('salesChart').getContext('2d');
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#cbd5e1' : '#475569';
            const gridColor = isDark ? '#334155' : '#e2e8f0';

            // Pisahkan ke blok PHP murni agar tidak error saat di-*parse* oleh Blade
            @php
                $fallbackData = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
                $fallbackLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
                
                $finalData = $chartData['data'] ?? $fallbackData;
                $finalLabels = $chartData['labels'] ?? $fallbackLabels;
            @endphp

            const dataValues = @json($finalData);
            const labels = @json($finalLabels);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: dataValues,
                        backgroundColor: '#3498db',
                        borderColor: '#2980b9',
                        borderWidth: 1,
                        borderRadius: 2, // Sedikit melembutkan ujung batang agar tidak terlalu kaku
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        x: { ticks: { color: textColor, font: {size: 10, weight: 'bold'} }, grid: { display: false } },
                        y: { 
                            ticks: { 
                                color: textColor,
                                font: {size: 10},
                                callback: function(value) {
                                    // Memformat angka ribuan di sumbu Y (misal: 1M, 500Rb)
                                    if (value >= 1000000) return (value / 1000000) + ' Jt';
                                    if (value >= 1000) return (value / 1000) + ' Rb';
                                    return value;
                                }
                            }, 
                            grid: { color: gridColor, borderDash: [5, 5] } 
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
<x-app-layout>
    <style>
        /* Sembunyikan area struk di layar normal */
        #print-receipt { display: none; }
        
        /* Logika Print dinamis (Laporan Kertas vs Struk Thermal) */
        @media print {
            .no-print, header, aside, form, button, .summary-cards { display: none !important; }
            
            /* Jika sedang mencetak struk thermal */
            body.printing-receipt * { visibility: hidden; }
            body.printing-receipt #print-receipt, body.printing-receipt #print-receipt * { visibility: visible; }
            body.printing-receipt #print-receipt {
                display: block; position: absolute; left: 0; top: 0; width: 58mm;
                padding: 2mm; margin: 0; font-family: 'Courier New', Courier, monospace; font-size: 11px; color: #000; background: #fff;
            }
            body.printing-receipt { margin: 0; }
            @page { size: auto; }
            
            /* Jika sedang mencetak laporan tabel biasa (PDF) */
            body:not(.printing-receipt) { background-color: #fff; color: #000; padding: 20px; }
            body:not(.printing-receipt) .print-area { display: block; width: 100%; }
        }
        
        .dashed-line { border-bottom: 1px dashed #000; margin: 5px 0; }
        nav[role="navigation"] a, nav[role="navigation"] span { border-radius: 0 !important; }
    </style>

    <div x-data="laporanApp()">

        <div class="mb-6 pb-2 border-b-2 border-slate-200 dark:border-slate-700 flex justify-between items-end no-print">
            <div>
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white uppercase tracking-tight">Laporan Penjualan</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Analisis dan filter data riwayat transaksi toko.</p>
            </div>
            
            <div class="flex space-x-2">
                <button onclick="window.print()" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 text-sm font-medium transition-colors border border-slate-900 flex items-center shadow-sm">
                    <i class="fa-solid fa-print mr-2"></i> Cetak Laporan
                </button>
                
                <a href="{{ route('laporan.export', request()->query()) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 text-sm font-medium transition-colors border border-emerald-700 flex items-center shadow-sm">
    <i class="fa-solid fa-file-excel mr-2"></i> Export Excel
</a>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm mb-6 no-print">
            <div class="bg-slate-100 dark:bg-slate-700/50 px-4 py-3 border-b border-slate-300 dark:border-slate-700">
                <h3 class="font-semibold text-slate-700 dark:text-slate-200 uppercase text-xs tracking-widest"><i class="fa-solid fa-filter mr-2"></i>Filter Laporan Terperinci</h3>
            </div>
            <div class="p-4">
                <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-4 items-end">
                    
                    <div class="lg:col-span-2">
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Pencarian Invoice</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nomor INV..." 
                            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Bulan</label>
                        <select name="bulan" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm">
                            <option value="all">Semua</option>
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 10)) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Tahun</label>
                        <select name="tahun" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm">
                            <option value="all">Semua</option>
                            @foreach($tahunList as $t)
                                <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Dari Tgl</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" 
                            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm text-slate-500">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Sampai Tgl</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" 
                            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm text-slate-500">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Kasir</label>
                        <select name="user_id" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-sm">
                            <option value="all">Semua Kasir</option>
                            @foreach($kasir as $k)
                                <option value="{{ $k->id }}" {{ request('user_id') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-7 flex space-x-3 pt-2 border-t border-slate-200 dark:border-slate-700 mt-2">
                        <button type="submit" class="px-6 py-2 bg-pos-header hover:bg-pos-active text-white font-bold text-xs uppercase tracking-widest transition-colors border border-pos-header flex items-center shadow-sm">
                            <i class="fa-solid fa-magnifying-glass mr-2"></i> Terapkan Filter
                        </button>
                        <a href="{{ route('laporan.index') }}" class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs uppercase tracking-widest transition-colors border border-slate-300 flex items-center">
                            Reset Form
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 summary-cards no-print">
            <div class="bg-pos-header text-white p-4 border border-pos-active shadow-sm flex items-center justify-between transition-transform hover:-translate-y-1">
                <div>
                    <p class="text-[10px] uppercase tracking-widest font-bold opacity-80 mb-1">Total Pendapatan Terfilter</p>
                    <p class="text-3xl font-black">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                </div>
                <i class="fa-solid fa-wallet text-5xl opacity-50"></i>
            </div>
            <div class="bg-emerald-600 text-white p-4 border border-emerald-700 shadow-sm flex items-center justify-between transition-transform hover:-translate-y-1">
                <div>
                    <p class="text-[10px] uppercase tracking-widest font-bold opacity-80 mb-1">Total Transaksi Terfilter</p>
                    <p class="text-3xl font-black">{{ number_format($totalTransaksi, 0, ',', '.') }} <span class="text-base font-normal">Struk</span></p>
                </div>
                <i class="fa-solid fa-receipt text-5xl opacity-50"></i>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col mb-10 print-area">
            
            <div class="hidden print:block text-center mb-6">
                <h1 class="text-2xl font-bold uppercase">Laporan Penjualan</h1>
                <p>Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
                <hr class="mt-2 border-black">
            </div>

            <div class="bg-slate-100 dark:bg-slate-700/50 px-4 py-2 border-b border-slate-300 dark:border-slate-700 flex justify-between items-center no-print">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Menampilkan {{ $laporan->firstItem() ?? 0 }} - {{ $laporan->lastItem() ?? 0 }} dari {{ $laporan->total() }} Data</span>
                
                <form action="{{ route('laporan.index') }}" method="GET" class="flex items-center text-sm">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="bulan" value="{{ request('bulan') }}">
                    <input type="hidden" name="tahun" value="{{ request('tahun') }}">
                    <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                    <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                    <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                    
                    <label class="mr-2 text-slate-500 font-bold uppercase tracking-widest text-[10px]">Tampilkan:</label>
                    <select name="per_page" onchange="this.form.submit()" class="px-2 py-1 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 outline-none dark:text-white text-xs font-bold">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 uppercase text-[10px] tracking-wider border-b border-slate-300 dark:border-slate-700">
                            <th class="px-4 py-3 font-bold">Waktu Transaksi</th>
                            <th class="px-4 py-3 font-bold">No. Invoice</th>
                            <th class="px-4 py-3 font-bold">Kasir</th>
                            <th class="px-4 py-3 font-bold text-center">Item Dibeli</th>
                            <th class="px-4 py-3 font-bold text-right">Total Nominal</th>
                            <th class="px-4 py-3 font-bold text-center w-40 no-print">Aksi Cetak</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs text-slate-700 dark:text-slate-300">
                        @forelse ($laporan as $item)
                            <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/25">
                                <td class="px-4 py-3">{{ $item->created_at->format('d/m/Y - H:i') }}</td>
                                <td class="px-4 py-3 font-bold text-pos-header">{{ $item->invoice }}</td>
                                <td class="px-4 py-3 uppercase tracking-tight">{{ $item->user->name }}</td>
                                <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-slate-200 dark:bg-slate-700 font-bold border border-slate-300 dark:border-slate-600">{{ $item->details->sum('qty') }} Pcs</span></td>
                                <td class="px-4 py-3 text-right font-black text-slate-900 dark:text-white text-sm">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center flex justify-center space-x-2 no-print">
                                    <button @click="openDetail({{ json_encode($item) }})" class="bg-slate-100 text-slate-600 hover:bg-slate-600 hover:text-white px-3 py-1 font-bold transition-colors uppercase text-[10px] border border-slate-300">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </button>
                                    
                                    <button @click="cetakStruk({{ json_encode($item) }})" class="bg-pos-header text-white hover:bg-pos-active px-3 py-1 font-bold transition-colors uppercase text-[10px] border border-pos-header">
                                        <i class="fa-solid fa-print"></i> Struk
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-500 uppercase tracking-widest text-[10px] font-bold">Tidak ada data transaksi yang cocok dengan filter Anda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 no-print">
                {{ $laporan->links() }}
            </div>
        </div>

        <div id="print-receipt">
            <div style="text-align: center; margin-bottom: 5px;">
                <h2 style="margin: 0; font-size: 16px; font-weight: bold;" x-text="setting.nama_toko"></h2>
                <p style="margin: 2px 0 0 0; font-size: 10px;" x-text="setting.alamat || 'Alamat Belum Diatur'"></p>
                <p style="margin: 2px 0 0 0; font-size: 10px;">Telp: <span x-text="setting.telepon || '-'"></span></p>
            </div>

            <div class="dashed-line"></div>

            <table style="width: 100%; font-size: 11px; margin-bottom: 5px;">
                <tr><td style="width: 25%;">INV</td><td style="width: 5%;">:</td><td style="width: 70%;" x-text="detailData?.invoice"></td></tr>
                <tr><td>Kasir</td><td>:</td><td x-text="detailData?.user?.name"></td></tr>
                <tr><td>Waktu</td><td>:</td><td x-text="detailData ? formatDate(detailData.created_at) : ''"></td></tr>
            </table>

            <div class="dashed-line"></div>

            <table style="width: 100%; font-size: 11px; border-collapse: collapse;">
                <template x-for="detail in detailData?.details" :key="detail.id">
                    <tbody>
                        <tr>
                            <td colspan="3" style="padding-bottom: 2px; font-weight: bold;" x-text="detail.produk.nama_produk"></td>
                        </tr>
                        <tr>
                            <td style="width: 15%; vertical-align: top;" x-text="detail.qty + 'x'"></td>
                            <td style="width: 35%; vertical-align: top;" x-text="formatRupiah(detail.harga_satuan).replace('Rp', '').trim()"></td>
                            <td style="width: 50%; text-align: right; vertical-align: top;" x-text="formatRupiah(detail.subtotal).replace('Rp', '').trim()"></td>
                        </tr>
                    </tbody>
                </template>
            </table>

            <div class="dashed-line"></div>

            <table style="width: 100%; font-size: 11px; font-weight: bold;">
                <tr><td style="width: 35%;">TOTAL</td><td style="width: 5%;">:</td><td style="width: 60%; text-align: right;" x-text="formatRupiah(detailData?.total_harga)"></td></tr>
                <tr><td>TUNAI</td><td>:</td><td style="text-align: right;" x-text="formatRupiah(detailData?.bayar)"></td></tr>
                <tr><td>KEMBALI</td><td>:</td><td style="text-align: right;" x-text="formatRupiah(detailData?.kembali)"></td></tr>
            </table>

            <div class="dashed-line"></div>

            <div style="text-align: center; font-size: 10px; margin-top: 10px;">
                <p style="margin: 0;">-- CETAK ULANG --</p>
                <p style="margin: 0;">Terima Kasih</p>
                <p style="margin: 2px 0 0 0;">Barang yang dibeli tidak dapat ditukar.</p>
            </div>
        </div>

        <div x-show="isDetailOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto no-print">
            <div x-show="isDetailOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
            
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <div x-show="isDetailOpen" x-transition.scale.95 class="relative inline-block w-full max-w-2xl text-left align-middle transition-all transform bg-white dark:bg-slate-800 shadow-2xl border border-slate-300 dark:border-slate-700" @click.away="isDetailOpen = false">
                    
                    <div class="flex justify-between items-center p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white uppercase tracking-wider">Detail Transaksi <span class="text-pos-header" x-text="detailData?.invoice"></span></h3>
                        <button @click="isDetailOpen = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-xl"></i></button>
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between text-xs mb-4 pb-4 border-b border-dashed border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-400">
                            <div>
                                <p class="mb-1 font-bold uppercase tracking-widest text-[10px]">Kasir Bertugas:</p>
                                <p class="uppercase text-sm text-slate-800 dark:text-white font-bold" x-text="detailData?.user.name"></p>
                            </div>
                            <div class="text-right">
                                <p class="mb-1 font-bold uppercase tracking-widest text-[10px]">Waktu Transaksi:</p>
                                <p class="text-sm text-slate-800 dark:text-white font-bold" x-text="detailData ? formatDate(detailData.created_at) : ''"></p>
                            </div>
                        </div>

                        <table class="w-full text-xs text-left mb-6 border-collapse">
                            <thead>
                                <tr class="border-b border-slate-300 dark:border-slate-600 uppercase text-[10px] text-slate-500 tracking-wider">
                                    <th class="pb-2">Nama Produk</th>
                                    <th class="pb-2 text-center w-16">Qty</th>
                                    <th class="pb-2 text-right">Harga</th>
                                    <th class="pb-2 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="detail in detailData?.details" :key="detail.id">
                                    <tr class="border-b border-slate-100 dark:border-slate-700">
                                        <td class="py-3 font-bold text-slate-800 dark:text-white" x-text="detail.produk.nama_produk"></td>
                                        <td class="py-3 text-center" x-text="detail.qty"></td>
                                        <td class="py-3 text-right text-slate-500" x-text="formatRupiah(detail.harga_satuan)"></td>
                                        <td class="py-3 text-right font-black text-pos-header" x-text="formatRupiah(detail.subtotal)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                        <div class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-4 text-sm">
                            <div class="flex justify-between mb-2">
                                <span class="text-slate-500 font-bold uppercase tracking-widest text-[10px]">Total Belanja</span>
                                <span class="font-black text-slate-800 dark:text-white text-lg" x-text="formatRupiah(detailData?.total_harga)"></span>
                            </div>
                            <div class="flex justify-between mb-2">
                                <span class="text-slate-500 font-bold uppercase tracking-widest text-[10px]">Tunai Diterima</span>
                                <span class="font-bold text-slate-600 dark:text-slate-300" x-text="formatRupiah(detailData?.bayar)"></span>
                            </div>
                            <div class="flex justify-between pt-3 border-t border-slate-200 dark:border-slate-700 mt-2">
                                <span class="text-slate-500 font-bold uppercase tracking-widest text-[10px]">Uang Kembalian</span>
                                <span class="font-black text-emerald-500 text-lg" x-text="formatRupiah(detailData?.kembali)"></span>
                            </div>
                        </div>
                        
                        <div class="mt-4 flex justify-end">
                            <button @click="cetakStruk(detailData)" class="px-4 py-2 bg-pos-header hover:bg-pos-active text-white text-[10px] font-bold uppercase tracking-widest transition-colors flex items-center shadow-sm">
                                <i class="fa-solid fa-print mr-2"></i> Cetak Ulang Struk
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('laporanApp', () => ({
                isDetailOpen: false, 
                detailData: null,
                setting: @json($setting ?? ['nama_toko' => 'POS SYSTEM']),
                
                openDetail(item) {
                    this.detailData = item;
                    this.isDetailOpen = true;
                },

                cetakStruk(item) {
                    this.detailData = item;
                    // Tambahkan class agar print menargetkan area struk saja
                    document.body.classList.add('printing-receipt');
                    
                    // Gunakan nextTick agar DOM selesai update data sebelum dialog print muncul
                    this.$nextTick(() => {
                        setTimeout(() => {
                            window.print();
                            setTimeout(() => { document.body.classList.remove('printing-receipt'); }, 500);
                        }, 300);
                    });
                },
                
                formatRupiah(angka) {
                    if(!angka) return 'Rp 0';
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
                },

                formatDate(dateString) {
                    if(!dateString) return '';
                    const date = new Date(dateString);
                    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
                }
            }));
        });
    </script>
</x-app-layout>
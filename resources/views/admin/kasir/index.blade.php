<x-app-layout>
    <style>
        /* Sembunyikan area print di layar normal */
        @media screen {
            #print-area { display: none; }
        }

        /* Mode Print */
        @media print {
            @page {
                size: 58mm auto; /* Ukuran standar kertas thermal POS */
                margin: 0;
            }
            
            /* Sembunyikan elemen UI POS saat print */
            .no-print { 
                display: none !important; 
            }
            
            /* Tampilkan area print */
            #print-area {
                display: block !important;
                width: 58mm; /* Sesuaikan dengan lebar printer */
                padding: 2mm;
                font-family: 'Courier New', Courier, monospace;
                font-size: 12px;
                color: #000;
                background: #fff;
            }
            .dashed-line {
                border-bottom: 1px dashed #000;
                margin: 5px 0;
            }
        }
    </style>

    <div x-data="cashierApp()" x-init="initData()">
        
        <div class="no-print flex flex-col lg:flex-row gap-4 h-[calc(100vh-8rem)]">
            
            <div class="w-full lg:w-2/3 flex flex-col bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm overflow-hidden">
                <div class="p-4 bg-slate-100 dark:bg-slate-700/50 border-b border-slate-300 dark:border-slate-700 flex gap-2">
                    <input type="text" x-model="search" placeholder="Cari SKU atau Nama Produk..." 
                        class="w-full px-4 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white transition-colors">
                    
                    <select x-model="kategoriFilter" class="px-4 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white">
                        <option value="all">Semua Kategori</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 overflow-y-auto p-4 bg-pos-bg dark:bg-slate-900/50">
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        <template x-for="item in filteredProducts" :key="item.id">
                            <div @click="addToCart(item)" 
                                 class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 cursor-pointer hover:border-pos-header dark:hover:border-pos-header transition-all flex flex-col group h-full">
                                
                                <div class="h-32 bg-slate-100 dark:bg-slate-700 flex items-center justify-center border-b border-slate-300 dark:border-slate-600 overflow-hidden relative">
                                    <div class="absolute top-0 right-0 bg-pos-header text-white text-[10px] font-bold px-2 py-1">
                                        Stok: <span x-text="item.stok"></span>
                                    </div>
                                    
                                    <template x-if="item.gambar">
                                        <img :src="'/storage/' + item.gambar" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                    </template>
                                    <template x-if="!item.gambar">
                                        <i class="fa-solid fa-image text-4xl text-slate-300 dark:text-slate-500"></i>
                                    </template>
                                </div>
                                
                                <div class="p-3 flex flex-col flex-1 justify-between">
                                    <div>
                                        <p class="text-xs text-slate-400 mb-1" x-text="item.sku"></p>
                                        <h4 class="text-sm font-bold text-slate-800 dark:text-white leading-tight" x-text="item.nama_produk"></h4>
                                    </div>
                                    <p class="text-pos-header font-bold mt-2" x-text="formatRupiah(item.harga)"></p>
                                </div>
                            </div>
                        </template>
                        
                        <div x-show="filteredProducts.length === 0" class="col-span-full py-10 text-center text-slate-500">
                            Produk tidak ditemukan atau stok habis.
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/3 flex flex-col bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 shadow-sm overflow-hidden">
                <div class="p-4 bg-pos-header text-white flex justify-between items-center">
                    <h3 class="font-bold uppercase tracking-wider flex items-center"><i class="fa-solid fa-cart-shopping mr-2"></i> Register</h3>
                    <button @click="clearCart()" class="text-xs bg-white/20 hover:bg-white/30 px-2 py-1 transition-colors">Kosongkan</button>
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50 dark:bg-slate-900/50 border-b border-slate-300 dark:border-slate-700">
                    <template x-for="(item, index) in cart" :key="item.id">
                        <div class="flex flex-col bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 p-3 shadow-sm">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="text-sm font-bold text-slate-800 dark:text-white leading-tight w-2/3" x-text="item.nama"></h4>
                                <p class="text-sm font-bold text-pos-header w-1/3 text-right" x-text="formatRupiah(item.harga * item.qty)"></p>
                            </div>
                            <div class="flex justify-between items-center mt-auto">
                                <p class="text-xs text-slate-500" x-text="formatRupiah(item.harga) + ' / item'"></p>
                                <div class="flex items-center border border-slate-300 dark:border-slate-600">
                                    <button @click="decrementQty(index)" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300 transition-colors"><i class="fa-solid fa-minus text-[10px]"></i></button>
                                    <input type="number" x-model.number="item.qty" @change="validateQty(index)" class="w-10 text-center py-1 text-sm bg-transparent outline-none dark:text-white" min="1">
                                    <button @click="incrementQty(index)" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300 transition-colors"><i class="fa-solid fa-plus text-[10px]"></i></button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div x-show="cart.length === 0" class="flex flex-col items-center justify-center h-full text-slate-400 space-y-2 opacity-50">
                        <i class="fa-solid fa-cart-arrow-down text-4xl"></i>
                        <p class="text-sm uppercase tracking-widest font-semibold">Keranjang Kosong</p>
                    </div>
                </div>

                <div class="p-4 bg-white dark:bg-slate-800 flex flex-col gap-3">
                    <div class="flex justify-between items-center text-lg">
                        <span class="font-bold text-slate-600 dark:text-slate-300 uppercase">Total</span>
                        <span class="font-bold text-2xl text-slate-800 dark:text-white" x-text="formatRupiah(totalCart)"></span>
                    </div>
                    
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Uang Diterima (Rp)</label>
                        <input type="number" x-model.number="uangBayar" class="w-full px-4 py-3 text-xl font-bold bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 focus:border-pos-header outline-none dark:text-white text-right">
                    </div>

                    <div class="flex justify-between items-center text-sm border-t border-slate-200 dark:border-slate-700 pt-2">
                        <span class="font-semibold text-slate-500">Kembalian</span>
                        <span class="font-bold text-lg" :class="kembalian < 0 ? 'text-red-500' : 'text-emerald-500'" x-text="formatRupiah(kembalian)"></span>
                    </div>

                    <button @click="prosesCheckout()" 
                            :disabled="cart.length === 0 || uangBayar < totalCart || isLoading"
                            class="w-full mt-2 py-4 text-white font-bold uppercase tracking-widest transition-all shadow-md flex justify-center items-center"
                            :class="(cart.length === 0 || uangBayar < totalCart) ? 'bg-slate-400 cursor-not-allowed' : 'bg-pos-header hover:bg-pos-active'">
                        <i class="fa-solid fa-money-bill-wave mr-2" x-show="!isLoading"></i>
                        <i class="fa-solid fa-spinner fa-spin mr-2" x-show="isLoading" style="display: none;"></i>
                        <span x-text="isLoading ? 'Memproses...' : 'Bayar Sekarang'"></span>
                    </button>
                </div>
            </div>
        </div>

        <div id="print-area">
            <div style="text-align: center; margin-bottom: 5px;">
                <h2 style="margin: 0; font-size: 16px; font-weight: bold;">GIFFARI STORE</h2>
                <p style="margin: 2px 0 0 0; font-size: 10px;">Jl. Contoh Alamat Toko No. 123</p>
                <p style="margin: 2px 0 0 0; font-size: 10px;">Telp: 0812-3456-7890</p>
            </div>

            <div class="dashed-line"></div>

            <table style="width: 100%; font-size: 11px; margin-bottom: 5px;">
                <tr>
                    <td style="width: 25%;">INV</td>
                    <td style="width: 5%;">:</td>
                    <td style="width: 70%;" x-text="receiptData.invoice"></td>
                </tr>
                <tr>
                    <td>Kasir</td>
                    <td>:</td>
                    <td x-text="receiptData.kasir"></td>
                </tr>
                <tr>
                    <td>Waktu</td>
                    <td>:</td>
                    <td x-text="receiptData.waktu"></td>
                </tr>
            </table>

            <div class="dashed-line"></div>

            <table style="width: 100%; font-size: 11px; border-collapse: collapse;">
                <template x-for="item in receiptData.items" :key="item.id">
                    <tbody>
                        <tr>
                            <td colspan="3" style="padding-bottom: 2px; font-weight: bold;" x-text="item.nama"></td>
                        </tr>
                        <tr>
                            <td style="width: 15%; vertical-align: top;" x-text="item.qty + 'x'"></td>
                            <td style="width: 35%; vertical-align: top;" x-text="formatRupiah(item.harga).replace('Rp', '').trim()"></td>
                            <td style="width: 50%; text-align: right; vertical-align: top;" x-text="formatRupiah(item.harga * item.qty).replace('Rp', '').trim()"></td>
                        </tr>
                    </tbody>
                </template>
            </table>

            <div class="dashed-line"></div>

            <table style="width: 100%; font-size: 11px; font-weight: bold;">
                <tr>
                    <td style="width: 35%;">TOTAL</td>
                    <td style="width: 5%;">:</td>
                    <td style="width: 60%; text-align: right;" x-text="formatRupiah(receiptData.total)"></td>
                </tr>
                <tr>
                    <td>TUNAI</td>
                    <td>:</td>
                    <td style="text-align: right;" x-text="formatRupiah(receiptData.bayar)"></td>
                </tr>
                <tr>
                    <td>KEMBALI</td>
                    <td>:</td>
                    <td style="text-align: right;" x-text="formatRupiah(receiptData.kembali)"></td>
                </tr>
            </table>

            <div class="dashed-line"></div>

            <div style="text-align: center; font-size: 10px; margin-top: 10px;">
                <p style="margin: 0;">Terima Kasih</p>
                <p style="margin: 2px 0 0 0;">Barang yang dibeli tidak dapat ditukar.</p>
            </div>
        </div>
        
    </div> <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('cashierApp', () => ({
                allProducts: [],
                cart: [],
                search: '',
                kategoriFilter: 'all',
                uangBayar: '',
                isLoading: false,
                receiptData: { invoice: '', kasir: '', waktu: '', items: [], total: 0, bayar: 0, kembali: 0 },

                initData() {
                    this.allProducts = @json($produk);
                },

                get filteredProducts() {
                    return this.allProducts.filter(item => {
                        const matchesSearch = item.nama_produk.toLowerCase().includes(this.search.toLowerCase()) || 
                                              item.sku.toLowerCase().includes(this.search.toLowerCase());
                        const matchesKategori = this.kategoriFilter === 'all' || item.kategori_id == this.kategoriFilter;
                        return matchesSearch && matchesKategori;
                    });
                },

                get totalCart() {
                    return this.cart.reduce((total, item) => total + (item.harga * item.qty), 0);
                },

                get kembalian() {
                    if(!this.uangBayar) return 0;
                    return this.uangBayar - this.totalCart;
                },

                addToCart(product) {
                    const existing = this.cart.find(i => i.id === product.id);
                    if (existing) {
                        if (existing.qty < product.stok) {
                            existing.qty++;
                        } else {
                            Swal.fire({ icon: 'warning', title: 'Stok Maksimum', text: 'Stok tersisa hanya ' + product.stok, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                        }
                    } else {
                        this.cart.push({
                            id: product.id,
                            sku: product.sku,
                            nama: product.nama_produk,
                            harga: product.harga,
                            qty: 1,
                            stok_maks: product.stok
                        });
                    }
                },

                incrementQty(index) {
                    if (this.cart[index].qty < this.cart[index].stok_maks) {
                        this.cart[index].qty++;
                    } else {
                        Swal.fire({ icon: 'warning', title: 'Stok Maksimum', text: 'Stok tidak cukup.', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
                    }
                },

                decrementQty(index) {
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty--;
                    } else {
                        this.cart.splice(index, 1);
                    }
                },

                validateQty(index) {
                    if (this.cart[index].qty > this.cart[index].stok_maks) {
                        this.cart[index].qty = this.cart[index].stok_maks;
                    }
                    if (this.cart[index].qty < 1 || isNaN(this.cart[index].qty)) {
                        this.cart[index].qty = 1;
                    }
                },

                clearCart() {
                    if(this.cart.length > 0) {
                        Swal.fire({
                            title: 'Kosongkan Keranjang?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            confirmButtonText: 'Ya, Kosongkan',
                            cancelButtonText: 'Batal',
                            customClass: { popup: 'rounded-none border border-slate-300' }
                        }).then((result) => {
                            if (result.isConfirmed) this.cart = [];
                        });
                    }
                },

                formatRupiah(angka) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
                },

                async prosesCheckout() {
                    if (this.uangBayar < this.totalCart) return;
                    
                    this.isLoading = true;

                    try {
                        const response = await fetch('{{ route('kasir.checkout') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                cart: this.cart,
                                total: this.totalCart,
                                bayar: this.uangBayar,
                                kembali: this.kembalian
                            })
                        });

                        const result = await response.json();

                        if (result.success) {
                            this.receiptData = {
                                invoice: result.transaksi.invoice,
                                kasir: result.kasir,
                                waktu: result.waktu,
                                items: [...this.cart],
                                total: result.transaksi.total_harga,
                                bayar: result.transaksi.bayar,
                                kembali: result.transaksi.kembali
                            };

                            Swal.fire({
                                icon: 'success',
                                title: 'Pembayaran Berhasil!',
                                text: 'Kembalian: ' + this.formatRupiah(this.kembalian),
                                background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a',
                                customClass: { popup: 'rounded-none border border-slate-300' },
                                confirmButtonText: 'Cetak Struk',
                                confirmButtonColor: '#3498db'
                            }).then(() => {
                                setTimeout(() => { window.print(); }, 500);
                            });

                            this.cart.forEach(cartItem => {
                                let prodIndex = this.allProducts.findIndex(p => p.id === cartItem.id);
                                if(prodIndex !== -1) {
                                    this.allProducts[prodIndex].stok -= cartItem.qty;
                                }
                            });

                            this.cart = [];
                            this.uangBayar = '';
                            
                        } else {
                            throw new Error(result.message || 'Terjadi kesalahan sistem.');
                        }
                    } catch (error) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: error.message });
                    } finally {
                        this.isLoading = false;
                    }
                }
            }));
        });
    </script>
</x-app-layout>
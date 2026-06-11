<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Toko AlloCuan — Belanja Sekarang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .emerald-gradient { background: linear-gradient(135deg, #059669 0%, #047857 60%, #065f46 100%); }
        .card-product:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
        .card-product { transition: all 0.3s ease; }
        .modal-backdrop { backdrop-filter: blur(4px); }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">

{{-- ===== NAVBAR ===== --}}
<nav class="emerald-gradient shadow-lg sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-white rounded-xl flex items-center justify-center shadow">
                <span class="text-emerald-700 font-black text-lg">A</span>
            </div>
            <div>
                <p class="text-white font-black text-lg leading-none">AlloCuan</p>
                <p class="text-emerald-200 text-xs">Kelola Bisnis, Cuan Lebih Cepat</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="hidden sm:block text-emerald-100 text-sm">Butuh bantuan?</span>
            <a href="https://wa.me/" target="_blank"
               class="bg-white/20 hover:bg-white/30 text-white text-sm font-medium
                      px-4 py-2 rounded-xl transition-colors">
                WhatsApp Kami
            </a>
        </div>
    </div>
</nav>

{{-- ===== HERO ===== --}}
<section class="emerald-gradient py-16 px-4">
    <div class="max-w-6xl mx-auto text-center">
        <h1 class="text-3xl sm:text-5xl font-black text-white mb-4 leading-tight">
            Kelola Bisnis Lebih Mudah,<br>
            <span class="text-yellow-300">Cuan Lebih Cepat 🚀</span>
        </h1>
        <p class="text-emerald-100 text-lg mb-8 max-w-xl mx-auto">
            Pesan produk favoritmu langsung dari toko kami. Mudah, cepat, dan terpercaya.
        </p>
        <a href="#produk"
           class="inline-flex items-center gap-2 bg-white text-emerald-700 font-bold
                  px-6 py-3 rounded-2xl shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1">
            Lihat Produk
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </a>
    </div>
</section>

{{-- ===== FLASH MESSAGE ===== --}}
@if(session('success'))
    <div class="max-w-6xl mx-auto px-4 mt-6">
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200
                    text-emerald-800 text-sm px-5 py-4 rounded-xl shadow-sm">
            <svg class="w-6 h-6 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-semibold">Pesanan Berhasil Dikirim! 🎉</p>
                <p class="text-emerald-700">{{ session('success') }}</p>
            </div>
        </div>
    </div>
@endif

{{-- ===== KATALOG PRODUK ===== --}}
<section id="produk" class="max-w-6xl mx-auto px-4 sm:px-6 py-12">

    <div class="text-center mb-10">
        <h2 class="text-2xl sm:text-3xl font-black text-gray-800 mb-2">Produk Tersedia</h2>
        <p class="text-gray-500">Pilih produk dan pesan langsung sekarang</p>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-20">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium text-lg">Belum ada produk tersedia</p>
            <p class="text-gray-400 text-sm mt-1">Silakan cek kembali nanti</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="card-product bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">

                    {{-- Gambar Produk --}}
                    <div class="h-48 bg-gradient-to-br from-emerald-50 to-teal-100 relative overflow-hidden">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover" />
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-16 h-16 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                        @endif
                        {{-- Badge Stok --}}
                        <div class="absolute top-3 right-3">
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full
                                {{ $product->stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                Stok: {{ $product->stock }}
                            </span>
                        </div>
                    </div>

                    {{-- Info Produk --}}
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800 text-base mb-1">{{ $product->name }}</h3>
                        @if($product->description)
                            <p class="text-gray-500 text-xs mb-3 line-clamp-2">{{ $product->description }}</p>
                        @endif
                        <div class="flex items-center justify-between mt-3">
                            <div>
                                <p class="text-xs text-gray-400">Harga</p>
                                <p class="text-emerald-600 font-black text-lg">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            </div>
                            <button onclick="openModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }}, '{{ $product->unit }}')"
                                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold
                                           px-4 py-2.5 rounded-xl transition-colors shadow-sm hover:shadow-md">
                                Beli Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- ===== FOOTER ===== --}}
<footer class="bg-gray-800 text-gray-400 text-center py-6 mt-10">
    <p class="text-sm">© {{ date('Y') }} <span class="text-emerald-400 font-semibold">AlloCuan</span> — Sistem Otomasi Manajemen Stok & Order</p>
</footer>

{{-- ===== MODAL ORDER ===== --}}
<div id="orderModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 modal-backdrop bg-black/60">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all">

        {{-- Modal Header --}}
        <div class="emerald-gradient px-6 py-5 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-white font-bold text-lg">Form Pemesanan</h3>
                    <p id="modalProductName" class="text-emerald-200 text-sm"></p>
                </div>
                <button onclick="closeModal()"
                        class="text-white/70 hover:text-white hover:bg-white/20 p-2 rounded-xl transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <form action="{{ route('shop.order') }}" method="POST" class="px-6 py-5 space-y-4">
            @csrf
            <input type="hidden" name="product_id" id="modalProductId" />

            {{-- Info Harga --}}
            <div class="bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-3 flex justify-between items-center">
                <span class="text-sm text-gray-600">Harga Satuan</span>
                <span id="modalPrice" class="text-emerald-700 font-bold text-base"></span>
            </div>

            {{-- Nama Pembeli --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="customer_name"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                              focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                       placeholder="Masukkan nama lengkap kamu" required />
            </div>

            {{-- No WhatsApp --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Nomor WhatsApp <span class="text-red-500">*</span>
                </label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 border border-r-0 border-gray-300
                                 rounded-l-xl bg-gray-50 text-gray-500 text-sm">+62</span>
                    <input type="text" name="customer_phone"
                           class="flex-1 border border-gray-300 rounded-r-xl px-4 py-3 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                           placeholder="8xxxxxxxxxx" required />
                </div>
            </div>

            {{-- Jumlah --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Jumlah Beli <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-3">
                    <button type="button" onclick="changeQty(-1)"
                            class="w-10 h-10 rounded-xl border border-gray-300 bg-gray-50
                                   hover:bg-gray-100 text-gray-600 font-bold text-lg transition-colors">
                        −
                    </button>
                    <input type="number" name="quantity" id="qtyInput" value="1" min="1"
                           class="flex-1 border border-gray-300 rounded-xl px-4 py-3 text-sm text-center
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500"
                           onchange="updateSubtotal()" required />
                    <button type="button" onclick="changeQty(1)"
                            class="w-10 h-10 rounded-xl border border-gray-300 bg-gray-50
                                   hover:bg-gray-100 text-gray-600 font-bold text-lg transition-colors">
                        +
                    </button>
                </div>
                <p class="text-xs text-gray-400 mt-1">Stok tersedia: <span id="modalStock" class="font-medium text-gray-600"></span></p>
            </div>

            {{-- Total --}}
            <div class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 flex justify-between items-center">
                <span class="text-sm font-semibold text-gray-700">Total Pembayaran</span>
                <span id="modalSubtotal" class="text-emerald-700 font-black text-xl"></span>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold
                           py-3.5 rounded-xl transition-colors shadow-lg hover:shadow-xl text-base">
                🛒 Kirim Pesanan Sekarang
            </button>
        </form>
    </div>
</div>

<script>
    let currentPrice = 0;
    let maxStock = 0;

    function openModal(id, name, price, stock, unit) {
        currentPrice = price;
        maxStock     = stock;
        document.getElementById('modalProductId').value   = id;
        document.getElementById('modalProductName').textContent = name;
        document.getElementById('modalPrice').textContent = 'Rp ' + price.toLocaleString('id-ID');
        document.getElementById('modalStock').textContent = stock + ' ' + unit;
        document.getElementById('qtyInput').value         = 1;
        document.getElementById('qtyInput').max           = stock;
        updateSubtotal();
        const modal = document.getElementById('orderModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('orderModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function changeQty(delta) {
        const input = document.getElementById('qtyInput');
        let val = parseInt(input.value) + delta;
        if (val < 1) val = 1;
        if (val > maxStock) val = maxStock;
        input.value = val;
        updateSubtotal();
    }

    function updateSubtotal() {
        const qty      = parseInt(document.getElementById('qtyInput').value) || 1;
        const subtotal = currentPrice * qty;
        document.getElementById('modalSubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    }

    // Close modal on backdrop click
    document.getElementById('orderModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
</script>

</body>
</html>
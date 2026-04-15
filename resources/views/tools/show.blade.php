<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    ✨ {{ $tool->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $tool->code }} • {{ $tool->category->name ?? 'Tanpa Kategori' }}
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('tools.index') }}"
                   class="inline-flex items-center px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Toast Notifikasi --}}
    <div id="cartToast"
         class="hidden fixed top-6 right-6 z-50 flex items-center gap-3 bg-white border border-gray-200 shadow-xl rounded-xl px-5 py-3 text-sm font-medium text-gray-800 transition-all max-w-sm">
        <span id="cartToastIcon" class="text-xl">✅</span>
        <span id="cartToastMsg"></span>
    </div>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Alert --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg">❌ {{ session('error') }}</div>
            @endif

            <div class="flex flex-col lg:flex-row gap-8">

                {{-- ==================== KOLOM KIRI: INFO ALAT ==================== --}}
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

                        {{-- Header gradient --}}
                        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 p-8 border-b border-gray-100">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="px-3 py-1 bg-white/60 backdrop-blur-sm text-gray-700 rounded-full text-xs font-medium border border-gray-200">
                                            {{ $tool->code }}
                                        </span>
                                        <span class="px-3 py-1 bg-white/60 backdrop-blur-sm text-gray-700 rounded-full text-xs font-medium border border-gray-200">
                                            {{ $tool->category->name ?? 'No Category' }}
                                        </span>
                                    </div>
                                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $tool->name }}</h1>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                        Rp {{ number_format($tool->rental_price, 0, ',', '.') }}
                                        <span class="text-lg font-normal text-gray-500">/hari</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-8">

                            {{-- Quick Stats --}}
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

                                <div class="bg-gradient-to-br from-emerald-50 to-teal-50 p-5 rounded-xl border border-emerald-100">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-emerald-600">Stok Tersedia</p>
                                            <p class="text-2xl font-bold text-gray-900">
                                                {{ $tool->stock_available }}
                                                <span class="text-sm font-normal text-gray-500">/{{ $tool->stock_total }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gradient-to-br from-amber-50 to-orange-50 p-5 rounded-xl border border-amber-100">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-amber-600">Status</p>
                                            <span class="px-3 py-1 rounded-full text-sm font-medium mt-1 inline-block
                                                @if($tool->status === 'available') bg-emerald-100 text-emerald-800 border border-emerald-200
                                                @elseif($tool->status === 'borrowed') bg-amber-100 text-amber-800 border border-amber-200
                                                @else bg-rose-100 text-rose-800 border border-rose-200
                                                @endif">
                                                {{ ucfirst($tool->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gradient-to-br from-violet-50 to-fuchsia-50 p-5 rounded-xl border border-violet-100">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-violet-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-violet-600">Kategori</p>
                                            <p class="text-lg font-semibold text-gray-900 mt-1">
                                                {{ $tool->category->name ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            {{-- Deskripsi --}}
                            @if($tool->description)
                            <div class="mb-8">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                    <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    Deskripsi Alat
                                </h3>
                                <div class="bg-gray-50/50 p-5 rounded-xl border border-gray-100">
                                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $tool->description }}</p>
                                </div>
                            </div>
                            @endif

                            {{-- Foto Alat --}}
                            @if($tool->photo)
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                    <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    Foto Alat
                                </h3>
                                <div class="relative group cursor-pointer"
                                     onclick="openModal('{{ asset('storage/'.$tool->photo) }}', '{{ $tool->name }}')">
                                    <img src="{{ asset('storage/'.$tool->photo) }}"
                                         alt="{{ $tool->name }}"
                                         class="w-full h-64 md:h-80 object-cover rounded-xl shadow-sm border border-gray-200 group-hover:opacity-95 transition-all duration-300">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    <div class="absolute bottom-4 left-4 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <span class="text-sm bg-black/30 backdrop-blur-sm px-3 py-1 rounded-full">Klik untuk memperbesar</span>
                                    </div>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>

                {{-- ==================== KOLOM KANAN: ADMIN INFO + KERANJANG ==================== --}}
                <div class="lg:w-1/3">
                    <div class="sticky top-8 space-y-6">

                        {{-- ===== CARD TAMBAH KE KERANJANG (User Only) ===== --}}
                        @if(!Auth::user()->isAdmin() && !Auth::user()->isSuperAdmin())
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-5">
                                <h4 class="text-lg font-semibold text-white flex items-center gap-2">
                                    🛒 Pinjam Alat Ini
                                </h4>
                                <p class="text-blue-100 text-sm mt-1">
                                    Tambahkan ke keranjang untuk dipinjam bersama alat lainnya
                                </p>
                            </div>

                            <div class="p-5">
                                @if($tool->status === 'available' && $tool->stock_available > 0)

                                    {{-- Cek apakah sudah ada di keranjang --}}
                                    @php
                                        $inCart = \App\Models\Cart::where('user_id', auth()->id())
                                            ->where('tool_id', $tool->id)
                                            ->first();
                                    @endphp

                                    @if($inCart)
                                        <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-700">
                                            ✅ Sudah ada di keranjang ({{ $inCart->quantity }} unit).
                                            Kamu bisa menambah lagi atau langsung checkout.
                                        </div>
                                    @endif

                                    {{-- Pilih jumlah --}}
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Jumlah yang ingin dipinjam
                                        </label>
                                        <div class="flex items-center gap-3">
                                            <button type="button" onclick="decrementQty()"
                                                    class="w-9 h-9 rounded-lg border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition font-bold text-lg">
                                                −
                                            </button>
                                            <input type="number"
                                                   id="addQty"
                                                   value="1"
                                                   min="1"
                                                   max="{{ $tool->stock_available }}"
                                                   class="w-16 border border-gray-300 rounded-lg text-center text-base p-2 font-semibold focus:ring-blue-500 focus:border-blue-500">
                                            <button type="button" onclick="incrementQty()"
                                                    class="w-9 h-9 rounded-lg border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition font-bold text-lg">
                                                +
                                            </button>
                                            <span class="text-xs text-gray-400">
                                                maks. {{ $tool->stock_available }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Estimasi harga --}}
                                    <div class="mb-4 p-3 bg-gray-50 rounded-lg text-sm">
                                        <div class="flex justify-between text-gray-600">
                                            <span>Harga/hari/unit</span>
                                            <span>Rp {{ number_format($tool->rental_price, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between font-semibold text-gray-800 mt-1 pt-1 border-t border-gray-200">
                                            <span>Estimasi/hari</span>
                                            <span id="estimasiHarga" class="text-blue-700">
                                                Rp {{ number_format($tool->rental_price, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Tombol Tambah ke Keranjang --}}
                                    <button id="addToCartBtn"
                                            onclick="addToCart({{ $tool->id }})"
                                            class="w-full inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold shadow-md hover:shadow-lg transition-all duration-300 mb-2">
                                        🛒 Tambah ke Keranjang
                                    </button>

                                    {{-- Tombol Langsung ke Keranjang --}}
                                    <a href="{{ route('cart.index') }}"
                                       class="block w-full text-center px-6 py-2.5 border-2 border-blue-600 text-blue-600 hover:bg-blue-50 rounded-xl font-medium transition-all duration-300 text-sm">
                                        Lihat Keranjang →
                                    </a>

                                @else
                                    <div class="text-center py-6">
                                        <div class="text-4xl mb-3">😔</div>
                                        <p class="font-semibold text-gray-700">Stok Habis</p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Alat ini sedang tidak tersedia untuk dipinjam.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        {{-- ===== CARD INFO PEMILIK/ADMIN ===== --}}
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-r from-gray-900 to-gray-800 p-6">
                                <h4 class="text-lg font-semibold text-white flex items-center gap-3">
                                    <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    Informasi Pemilik
                                </h4>
                                <p class="text-gray-300 text-sm mt-2">Admin yang bertanggung jawab atas alat ini</p>
                            </div>

                            <div class="p-6">
                                @if($tool->user)
                                    <div class="flex items-start gap-4 mb-6 pb-6 border-b border-gray-100">
                                        <div class="relative">
                                            <div class="w-14 h-14 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center border border-gray-200">
                                                <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                            </div>
                                            <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-emerald-500 rounded-full border-2 border-white flex items-center justify-center">
                                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <h5 class="font-bold text-gray-900">{{ $tool->user->name }}</h5>
                                            <p class="text-gray-600 text-sm mt-1">{{ $tool->user->email }}</p>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 mt-2">
                                                ✓ Verified Admin
                                            </span>
                                        </div>
                                    </div>

                                    @php $address = $tool->user->primaryAddress(); @endphp
                                    @if($address)
                                        <div>
                                            <h6 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                                                <div class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                </div>
                                                Lokasi Penyimpanan
                                            </h6>
                                            <div class="bg-gradient-to-br from-rose-50 to-pink-50 p-4 rounded-xl border border-rose-100">
                                                <p class="text-gray-700 text-sm leading-relaxed">{{ $address->address_detail }}</p>
                                                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-rose-200">
                                                    <span class="text-xs text-rose-600 font-medium">Kode Pos: {{ $address->postal_code }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <p class="text-gray-500 text-sm">Alamat belum tersedia.</p>
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center py-8">
                                        <p class="text-gray-700 font-bold mb-1">Admin Tidak Ditemukan</p>
                                        <p class="text-gray-500 text-sm">Hubungi tim support untuk bantuan</p>
                                    </div>
                                @endif

                                {{-- Admin actions --}}
                                @if(Auth::user()->isAdmin())
                                <div class="mt-6 pt-6 border-t border-gray-100 grid grid-cols-2 gap-2">
                                    <a href="{{ route('tools.edit', $tool) }}"
                                       class="py-2 rounded-lg text-sm text-center bg-slate-100 hover:bg-slate-200 text-slate-600 transition">
                                        ✏️ Edit
                                    </a>
                                    <a href="{{ route('tools.tambah-stok', $tool->id) }}"
                                       class="py-2 rounded-lg text-sm text-center bg-green-100 text-green-700 hover:bg-green-200 transition">
                                        ➕ Tambah Stok
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Meta info --}}
                        <div class="bg-gradient-to-br from-slate-50 to-gray-50 border border-gray-100 rounded-xl p-5">
                            <h5 class="font-semibold text-gray-800 mb-3 flex items-center gap-2 text-sm">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Informasi Tambahan
                            </h5>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Terakhir Diperbarui</span>
                                    <span class="font-medium text-gray-900">{{ $tool->updated_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Ditambahkan</span>
                                    <span class="font-medium text-gray-900">{{ $tool->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">ID Alat</span>
                                    <span class="font-mono font-medium text-gray-900">{{ $tool->id }}</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Modal Preview Gambar --}}
    <div id="imageModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/80 backdrop-blur-sm">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative bg-white rounded-2xl max-w-5xl w-full max-h-[90vh] overflow-hidden border border-gray-200 shadow-2xl">
                <div class="flex justify-between items-center px-6 py-4 border-b bg-gradient-to-r from-gray-50 to-white">
                    <h3 class="text-lg font-semibold text-gray-900" id="modalTitle"></h3>
                    <button onclick="closeModal()"
                            class="text-gray-400 hover:text-gray-600 p-2 rounded-full hover:bg-gray-100 transition-colors">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto max-h-[70vh] flex justify-center">
                    <img id="modalImage" src="" alt="Preview" class="max-w-full h-auto rounded-lg shadow-lg">
                </div>
            </div>
        </div>
    </div>

    <script>
        const toolRentalPrice = {{ $tool->rental_price }};
        const maxStock        = {{ $tool->stock_available }};

        // ===== Qty Controls =====
        function incrementQty() {
            const input = document.getElementById('addQty');
            const val   = parseInt(input.value) || 1;
            if (val < maxStock) {
                input.value = val + 1;
                updateEstimasi();
            }
        }

        function decrementQty() {
            const input = document.getElementById('addQty');
            const val   = parseInt(input.value) || 1;
            if (val > 1) {
                input.value = val - 1;
                updateEstimasi();
            }
        }

        function updateEstimasi() {
            const qty = parseInt(document.getElementById('addQty').value) || 1;
            const est = qty * toolRentalPrice;
            document.getElementById('estimasiHarga').textContent =
                'Rp ' + est.toLocaleString('id-ID');
        }

        document.getElementById('addQty')?.addEventListener('input', updateEstimasi);

        // ===== Tambah ke Keranjang (AJAX) =====
        function addToCart(toolId) {
            const qty = parseInt(document.getElementById('addQty').value) || 1;
            const btn = document.getElementById('addToCartBtn');

            if (qty < 1 || qty > maxStock) {
                showToast('⚠️', `Jumlah harus antara 1 dan ${maxStock}.`);
                return;
            }

            btn.disabled    = true;
            btn.innerHTML   = '<svg class="animate-spin w-4 h-4 mr-2 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg> Menambahkan...';

            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ tool_id: toolId, quantity: qty }),
            })
            .then(r => r.json())
            .then(data => {
                showToast('✅', data.message || 'Berhasil ditambahkan ke keranjang!');

                // Update badge keranjang di navbar
                const badge = document.getElementById('cart-count-badge');
                if (badge && data.cart_count !== undefined) {
                    badge.textContent = data.cart_count;
                    badge.classList.remove('hidden');
                }
            })
            .catch(() => showToast('❌', 'Gagal menambahkan. Coba lagi.'))
            .finally(() => {
                btn.disabled  = false;
                btn.innerHTML = '🛒 Tambah ke Keranjang';
            });
        }

        // ===== Toast =====
        function showToast(icon, msg) {
            const toast = document.getElementById('cartToast');
            document.getElementById('cartToastIcon').textContent = icon;
            document.getElementById('cartToastMsg').textContent  = msg;
            toast.classList.remove('hidden');
            clearTimeout(window._toastTimer);
            window._toastTimer = setTimeout(() => toast.classList.add('hidden'), 3500);
        }

        // ===== Modal Gambar =====
        function openModal(src, title) {
            document.getElementById('modalImage').src          = src;
            document.getElementById('modalTitle').textContent  = title;
            document.getElementById('imageModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
        document.getElementById('imageModal').addEventListener('click', e => {
            if (e.target.id === 'imageModal') closeModal();
        });
    </script>
</x-app-layout>
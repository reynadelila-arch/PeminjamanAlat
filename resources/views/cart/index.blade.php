<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">🛒 Keranjang Peminjaman</h2>
            <a href="{{ route('tools.index') }}" class="text-sm text-blue-600 hover:underline">
                ← Tambah Alat Lagi
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded-lg">❌ {{ session('error') }}</div>
            @endif

            @if($cartItems->isEmpty())
                {{-- Keranjang kosong --}}
                <div class="bg-white rounded-xl shadow p-16 text-center">
                    <div class="text-6xl mb-4">🛒</div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Keranjang masih kosong</h3>
                    <p class="text-gray-500 mb-6">Yuk, tambahkan alat yang ingin kamu pinjam!</p>
                    <a href="{{ route('tools.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                        🔧 Lihat Daftar Alat
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- ===== DAFTAR ITEM ===== --}}
                    <div class="lg:col-span-2 space-y-4">
                        <div class="bg-white rounded-xl shadow overflow-hidden">
                            <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center">
                                <span class="font-semibold text-gray-700">
                                    {{ $cartItems->count() }} alat dipilih
                                </span>
                                <form action="{{ route('cart.clear') }}" method="POST"
                                      onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-sm text-red-500 hover:text-red-700 transition">
                                        🗑 Kosongkan Semua
                                    </button>
                                </form>
                            </div>

                            @foreach($cartItems as $item)
                            <div class="px-6 py-5 border-b last:border-b-0 flex items-start gap-4">

                                {{-- Foto alat --}}
                                <div class="w-16 h-16 bg-gray-100 rounded-lg flex-shrink-0 overflow-hidden">
                                    @if($item->tool->photo)
                                        <img src="{{ asset('storage/'.$item->tool->photo) }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-2xl">🔧</div>
                                    @endif
                                </div>

                                {{-- Info alat --}}
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-800 truncate">
                                        {{ $item->tool->name }}
                                    </h4>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $item->tool->category->name ?? '-' }} • Kode: {{ $item->tool->code }}
                                    </p>
                                    <p class="text-sm font-medium text-blue-700 mt-1">
                                        Rp {{ number_format($item->tool->rental_price, 0, ',', '.') }}/hari
                                    </p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        Stok tersedia: {{ $item->tool->stock_available }} unit
                                    </p>
                                </div>

                                {{-- Qty update --}}
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <form action="{{ route('cart.update', $item) }}" method="POST"
                                          class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label class="text-xs text-gray-500">Jml:</label>
                                        <input type="number"
                                               name="quantity"
                                               value="{{ $item->quantity }}"
                                               min="1"
                                               max="{{ $item->tool->stock_available }}"
                                               onchange="this.form.submit()"
                                               class="w-16 border border-gray-300 rounded-md text-sm text-center p-1 focus:ring-blue-500 focus:border-blue-500">
                                    </form>
                                </div>

                                {{-- Hapus --}}
                                <form action="{{ route('cart.remove', $item) }}" method="POST"
                                      class="flex-shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-400 hover:text-red-600 text-lg transition"
                                            title="Hapus">
                                        ✕
                                    </button>
                                </form>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- ===== RINGKASAN ===== --}}
                    <div class="space-y-4">
                        <div class="bg-white rounded-xl shadow p-6 sticky top-6">
                            <h3 class="font-semibold text-gray-800 mb-4 text-lg">📋 Ringkasan</h3>

                            <div class="space-y-2 text-sm text-gray-600 mb-4">
                                @foreach($cartItems as $item)
                                <div class="flex justify-between">
                                    <span class="truncate mr-2">
                                        {{ $item->tool->name }} (×{{ $item->quantity }})
                                    </span>
                                    <span class="text-gray-500 whitespace-nowrap">
                                        Rp {{ number_format($item->tool->rental_price * $item->quantity, 0, ',', '.') }}/hari
                                    </span>
                                </div>
                                @endforeach
                            </div>

                            <div class="border-t pt-3 mb-5">
                                <div class="flex justify-between font-semibold text-gray-800">
                                    <span>Total/hari</span>
                                    <span class="text-blue-700">
                                        Rp {{ number_format($cartItems->sum(fn($i) => $i->tool->rental_price * $i->quantity), 0, ',', '.') }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">
                                    × jumlah hari yang kamu pilih nanti
                                </p>
                            </div>

                            <a href="{{ route('cart.checkout') }}"
                               class="block w-full text-center py-3 px-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                                Lanjut ke Peminjaman →
                            </a>

                            <a href="{{ route('tools.index') }}"
                               class="block w-full text-center py-2 px-6 mt-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm rounded-lg transition">
                                + Tambah Alat Lagi
                            </a>
                        </div>
                    </div>

                </div>
            @endif
        </div>
    </div>
</x-app-layout>

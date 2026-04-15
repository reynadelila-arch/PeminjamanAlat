<x-app-layout>
 
        {{-- STATISTIK BARANG --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="glass p-6 border-l-4 border-blue-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Total Barang</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $totalItems }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-green-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Total Stok</p>
                        <p class="text-3xl font-bold text-slate-800">{{ number_format($totalStock) }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-yellow-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Total Admin</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $totalAdmins }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-purple-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-5-5A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Rata-rata Stok</p>
                        <p class="text-3xl font-bold text-slate-800">{{ round($avgStock, 1) }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE BARANG --}}
        <div class="glass">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-slate-800">
                    Daftar Inventaris Barang
                </h3>
                
                <div class="relative">
                    <input type="text" id="searchInput"
                           placeholder="Cari barang atau pemilik..."
                           class="glass-input bg-white/50 border border-slate-200 rounded-lg pl-10 pr-4 py-2 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400 shadow-sm w-64">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            @if(session('success'))
                <div class="m-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="m-4 p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if($items->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-slate-500 bg-white/50">
                            <tr>
                                <th class="px-6 py-3 text-left">Nama Barang</th>
                                <th class="px-6 py-3 text-left">Kategori</th>
                                <th class="px-6 py-3 text-left">Stok</th>
                                <th class="px-6 py-3 text-left">Harga Sewa</th>
                                <th class="px-6 py-3 text-left">Pemilik</th>
                                <th class="px-6 py-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach($items as $item)
                            <tr class="hover:bg-white/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if($item->photo)
                                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-slate-100 to-slate-200 rounded-lg flex items-center justify-center mr-3">
                                                <img src="{{ Storage::url($item->photo) }}" alt="{{ $item->name }}" class="h-10 w-10 rounded-lg object-cover">
                                            </div>
                                        @else
                                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-slate-100 to-slate-200 rounded-lg flex items-center justify-center mr-3">
                                                <svg class="h-6 w-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-medium text-slate-800">{{ $item->name }}</div>
                                            <div class="text-xs text-slate-500">Kode: {{ $item->code }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4">
                                    @if($item->category)
                                        <span class="inline-flex px-2.5 py-1 bg-slate-100 text-slate-700 rounded-full text-xs">
                                            {{ $item->category->nama_kategori ?? $item->category->name ?? 'Uncategorized' }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                                
                                <td class="px-6 py-4">
                                    @php
                                        $stockColor = $item->stock_available > 10 ? 'text-green-600' : ($item->stock_available > 0 ? 'text-yellow-600' : 'text-red-600');
                                    @endphp
                                    <span class="font-semibold {{ $stockColor }}">
                                        {{ number_format($item->stock_available) }}
                                    </span>
                                    @if($item->stock_available <= 5 && $item->stock_available > 0)
                                        <span class="ml-2 inline-flex px-2 py-0.5 bg-red-100 text-red-600 rounded-full text-xs font-medium">
                                            Menipis
                                        </span>
                                    @elseif($item->stock_available <= 0)
                                        <span class="ml-2 inline-flex px-2 py-0.5 bg-red-100 text-red-600 rounded-full text-xs font-medium">
                                            Habis
                                        </span>
                                    @endif
                                </td>
                                
                                <td class="px-6 py-4">
                                    <span class="font-medium text-slate-700">
                                        Rp {{ number_format($item->rental_price, 0, ',', '.') }}
                                    </span>
                                </td>
                                
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 bg-gradient-to-br from-slate-100 to-slate-200 rounded-full flex items-center justify-center">
                                            <span class="text-sm font-semibold text-slate-600">
                                                {{ strtoupper(substr($item->user->name ?? 'U', 0, 1)) }}
                                            </span>
                                        </div>
                                        <div class="ml-2">
                                            <div class="text-sm font-medium text-slate-700">
                                                {{ $item->user->name ?? 'Unknown' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex space-x-2">
                                        @if($item->user_id !== Auth::id())
                                            <form action="{{ route('superadmin.items.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        onclick="return confirm('Hapus barang {{ $item->name }}?')"
                                                        class="px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400 italic px-3 py-1.5 bg-slate-50 rounded">
                                                Milik Anda
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $items->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-16 px-6">
                    <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-slate-900">Belum ada barang</h3>
                    <p class="mt-2 text-sm text-slate-500">Tidak ada data barang ditemukan dalam sistem.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('keyup', function(e) {
                    const query = e.target.value.toLowerCase();
                    document.querySelectorAll('tbody tr').forEach(row => {
                        row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
                    });
                });
            }
        });
    </script>

    <style>
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .glass-input {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            transition: all 0.2s ease;
        }
        
        .glass-input:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: #94a3b8;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }
    </style>
</x-app-layout>
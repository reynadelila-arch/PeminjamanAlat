<x-app-layout>
  
    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="glass p-6 border-l-4 border-blue-400">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-slate-500">Total Peminjaman</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $rentals->count() }}</p>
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
                    <p class="text-sm text-slate-500">Aktif</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $rentals->where('status', 'active')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="glass p-6 border-l-4 border-yellow-400">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Menunggu Approval</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $rentals->where('approval_status', 'pending')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-purple-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Selesai</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $rentals->where('status', 'returned')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="glass">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-slate-800">
                    Daftar Peminjaman Alat
                </h3>
                
                <div class="flex items-center space-x-4">
                    @if(Auth::user()->isAdmin())
                        {{-- Untuk Admin: Tombol create peminjaman TIDAK DITAMPILKAN --}}
                        {{-- KOSONG --}}
                    @else
                        {{-- Untuk User biasa --}}
                        <a href="{{ route('rentals.create') }}" 
                           class="inline-flex items-center px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Pinjam Alat Baru
                        </a>
                    @endif
                    
                    <div class="relative">
                        <input type="text" id="searchInput"
                               placeholder="Cari alat..."
                               class="glass-input bg-white/50 border border-slate-200 rounded-lg pl-10 pr-4 py-2 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400 shadow-sm w-64">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="p-6">
                {{-- FILTER STATUS --}}
                <div class="flex flex-wrap gap-2 mb-6">
                    <a href="{{ route('rentals.index') }}" 
                       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ !request('status') ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Semua
                    </a>
                    <a href="{{ route('rentals.index') }}?status=active" 
                       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('status') == 'active' ? 'bg-green-100 text-green-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Aktif
                    </a>
                    <a href="{{ route('rentals.index') }}?status=waiting_return_approval" 
                       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('status') == 'waiting_return_approval' ? 'bg-yellow-100 text-yellow-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Menunggu Pengembalian
                    </a>
                    <a href="{{ route('rentals.index') }}?status=returned" 
                       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('status') == 'returned' ? 'bg-purple-100 text-purple-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Selesai
                    </a>
                    <a href="{{ route('rentals.index') }}?status=late" 
                       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('status') == 'late' ? 'bg-red-100 text-red-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Terlambat
                    </a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                @if($rentals->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-slate-500 bg-white/50">
                                <tr>
                                    <th class="px-6 py-3 text-left">Alat</th>
                                    @if(Auth::user()->isAdmin())
                                    <th class="px-6 py-3 text-left">Peminjam</th>
                                    @endif
                                    <th class="px-6 py-3 text-left text-center">Jumlah</th>
                                    <th class="px-6 py-3 text-left">Periode</th>
                                    <th class="px-6 py-3 text-left">Jenis</th>
                                    <th class="px-6 py-3 text-left">Status</th>
                                    <th class="px-6 py-3 text-left">Persetujuan</th>
                                    <th class="px-6 py-3 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @forelse($rentals as $rental)
                                <tr class="hover:bg-white/40 transition">
                                    {{-- Alat --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-slate-100 to-slate-200 rounded-md flex items-center justify-center mr-3">
                                                <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-medium text-slate-800">{{ $rental->tool->name }}</div>
                                                <div class="text-xs text-slate-500">{{ $rental->tool->code }}</div>
                                                <div class="text-xs text-slate-400">Kategori: {{ $rental->tool->category->name ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    {{-- Peminjam (Admin only) --}}
                                    @if(Auth::user()->isAdmin())
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-slate-800">{{ $rental->user->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $rental->user->email }}</div>
                                    </td>
                                    @endif
                                    
                                    {{-- Jumlah --}}
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-600">
                                            {{ $rental->quantity }}
                                        </span>
                                    </td>
                                    
                                    {{-- Periode --}}
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-slate-800">{{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}</div>
                                        <div class="flex items-center text-xs text-slate-500 mt-1">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    
                                    {{-- Jenis --}}
                                    <td class="px-6 py-4">
                                        @if($rental->rent_type === 'sewa')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-600">
                                                Sewa (Rp {{ number_format($rental->total_cost,0,',','.') }})
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-600">
                                                Gratis
                                            </span>
                                        @endif
                                    </td>
                                    
                                    {{-- Status --}}
                                    <td class="px-6 py-4">
                                        @php
                                            $statusConfig = [
                                                'active' => ['bg-blue-100 text-blue-600', '🔄 Sedang Dipinjam'],
                                                'waiting_return_approval' => ['bg-yellow-100 text-yellow-600', '⏳ Menunggu Admin'],
                                                'returned' => ['bg-purple-100 text-purple-600', '✅ Selesai'],
                                                'late' => ['bg-red-100 text-red-600', '⚠️ Terlambat'],
                                                'canceled' => ['bg-slate-100 text-slate-600', '❌ Dibatalkan'],
                                            ];
                                            [$statusClass, $statusText] = $statusConfig[$rental->status] ?? ['bg-slate-100 text-slate-600', ucfirst($rental->status)];
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    
                                    {{-- Persetujuan --}}
                                    <td class="px-6 py-4">
                                        @if($rental->approval_status === 'approved')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-600">
                                                ✅ Disetujui
                                            </span>
                                        @elseif($rental->approval_status === 'pending')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-600">
                                                ⏳ Menunggu
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">
                                                ❌ Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    
                                    {{-- Aksi --}}
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col space-y-2">
                                            <!-- DETAIL -->
                                            <a href="{{ route('rentals.show', $rental) }}" 
                                               class="px-3 py-1.5 bg-slate-700 text-white text-xs font-medium rounded hover:bg-slate-800 flex items-center justify-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Detail
                                            </a>
                                            
                                            @if(Auth::user()->isAdmin())
                                                @if($rental->approval_status === 'pending')
                                                    <form action="{{ route('rentals.approve', $rental) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                                onclick="return confirm('Setujui peminjaman ini?')"
                                                                class="px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded hover:bg-green-700 flex items-center justify-center w-full">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            Setujui
                                                        </button>
                                                    </form>
                                                @endif
                                                
                                                @if($rental->status === 'waiting_return_approval')
                                                    <form action="{{ route('rentals.completeReturn', $rental) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                                onclick="return confirm('Konfirmasi pengembalian alat?')"
                                                                class="px-3 py-1.5 bg-purple-600 text-white text-xs font-medium rounded hover:bg-purple-700 flex items-center justify-center w-full">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Konfirmasi Kembali
                                                        </button>
                                                    </form>
                                                @endif
                                            @else
                                                <!-- USER ACTIONS -->
                                                @if($rental->approval_status === 'pending')
                                                    <form action="{{ route('rentals.cancel', $rental) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                onclick="return confirm('Batalkan peminjaman ini?')"
                                                                class="px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 flex items-center justify-center w-full">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                            Batalkan
                                                        </button>
                                                    </form>
                                                @endif
                                                
                                                @if($rental->approval_status === 'approved' && $rental->status === 'active')
                                                    <form action="{{ route('rentals.requestReturn', $rental) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                                onclick="return confirm('Ajukan pengembalian alat?')"
                                                                class="px-3 py-1.5 bg-purple-600 text-white text-xs font-medium rounded hover:bg-purple-700 flex items-center justify-center w-full">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Ajukan Pengembalian
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->isAdmin() ? '8' : '7' }}" class="px-6 py-12 text-center text-slate-400">
                                        <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-slate-900">Belum ada peminjaman</h3>
                                        <p class="mt-1 text-sm text-slate-500">Mulai dengan meminjam alat pertama Anda.</p>
                                        @if(!Auth::user()->isAdmin())
                                        <a href="{{ route('rentals.create') }}"
                                           class="inline-flex items-center mt-4 px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Pinjam Alat Baru
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- SEARCH --}}
    <script>
        document.getElementById('searchInput').addEventListener('input', e => {
            const q = e.target.value.toLowerCase()
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none'
            })
        })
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
        }
    </style>
</x-app-layout>
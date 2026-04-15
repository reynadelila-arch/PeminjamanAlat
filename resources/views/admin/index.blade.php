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
                        <p class="text-sm text-slate-500">Menunggu Persetujuan</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $rentals->where('approval_status', 'pending')->count() }}</p>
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
                        <p class="text-sm text-slate-500">Disetujui</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $rentals->where('approval_status', 'approved')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-purple-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Menunggu Pengembalian</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $rentals->where('status', 'waiting_return_approval')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="glass">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-slate-800">
                    Daftar Persetujuan Peminjaman
                </h3>
                
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" id="searchInput"
                               placeholder="Cari peminjam atau alat..."
                               class="glass-input bg-white/50 border border-slate-200 rounded-lg pl-10 pr-4 py-2 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400 shadow-sm w-64">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="p-6">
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
                                    <th class="px-6 py-3 text-left">Peminjam</th>
                                    <th class="px-6 py-3 text-left">Alat</th>
                                    <th class="px-6 py-3 text-left text-center">Jumlah</th>
                                    <th class="px-6 py-3 text-left">Periode</th>
                                    <th class="px-6 py-3 text-left">Status</th>
                                    <th class="px-6 py-3 text-left">Persetujuan</th>
                                    <th class="px-6 py-3 text-left">Foto</th>
                                    <th class="px-6 py-3 text-left">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200" id="rentalTableBody">
                                @forelse($rentals as $rental)
                                <tr class="hover:bg-white/40 transition rental-row">
                                    {{-- Peminjam --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-slate-100 to-slate-200 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-slate-600 font-semibold">{{ substr($rental->user->name,0,1) }}</span>
                                            </div>
                                            <div>
                                                <div class="font-medium text-slate-800">{{ $rental->user->name }}</div>
                                                <div class="text-xs text-slate-500">{{ $rental->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Alat --}}
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-slate-800">{{ $rental->tool->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $rental->tool->code }}</div>
                                        <div class="text-xs text-slate-400">Kategori: {{ $rental->tool->category->name ?? '-' }}</div>
                                    </td>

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

                                    {{-- Status --}}
                                    <td class="px-6 py-4">
                                        @php
                                            $statusConfig = [
                                                'active' => ['bg-blue-100 text-blue-600', '🔄 Aktif'],
                                                'waiting_return_approval' => ['bg-yellow-100 text-yellow-600', '⏳ Menunggu Pengembalian'],
                                                'returned' => ['bg-green-100 text-green-600', '✅ Dikembalikan'],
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
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Disetujui
                                            </span>
                                        @elseif($rental->approval_status === 'pending')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-600">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Menunggu
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Foto --}}
                                    <td class="px-6 py-4">
                                        @php
                                            $beforePhoto = $rental->toolPhotos->where('type','before')->first();
                                            $afterPhoto = $rental->toolPhotos->where('type','after')->first();
                                            $totalPhotos = $rental->toolPhotos->count();
                                        @endphp
                                        <div class="space-y-1">
                                            <div class="text-xs text-slate-700">
                                                <span class="inline-flex items-center">
                                                    <svg class="w-3 h-3 mr-1 {{ $beforePhoto ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    Sebelum: {!! $beforePhoto ? '<span class="text-green-600">✔ Ada</span>' : '<span class="text-red-600">✖ Tidak</span>' !!}
                                                </span>
                                            </div>
                                            <div class="text-xs text-slate-700">
                                                <span class="inline-flex items-center">
                                                    <svg class="w-3 h-3 mr-1 {{ $afterPhoto ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Sesudah: {!! $afterPhoto ? '<span class="text-green-600">✔ Ada</span>' : '<span class="text-red-600">✖ Tidak</span>' !!}
                                                </span>
                                            </div>
                                            @if($totalPhotos > 0)
                                            <a href="{{ route('tool_photo.show', $rental->id) }}" 
                                               class="text-xs text-blue-600 hover:text-blue-700 hover:underline">
                                                Lihat {{ $totalPhotos }} foto
                                            </a>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Aksi Admin --}}
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col space-y-2">
                                            @if($rental->approval_status === 'pending')
                                                <form action="{{ route('admin.rentals.approve', $rental) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            onclick="return confirm('Setujui peminjaman ini?')"
                                                            class="px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded hover:bg-green-700 flex items-center justify-center w-full">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        Approve
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.rentals.reject', $rental) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            onclick="return confirm('Tolak peminjaman ini?')"
                                                            class="px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 flex items-center justify-center w-full">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                        Reject
                                                    </button>
                                                </form>
                                            @elseif($rental->status === 'waiting_return_approval')
                                                @php $hasCompletePhotos = $beforePhoto && $afterPhoto; @endphp
                                                <form action="{{ route('admin.rentals.approveReturn', $rental) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        onclick="return confirm('Approve pengembalian alat?')"
                                                        class="px-3 py-1.5 {{ $hasCompletePhotos ? 'bg-blue-600 hover:bg-blue-700' : 'bg-slate-400 cursor-not-allowed' }} text-white text-xs font-medium rounded flex items-center justify-center w-full"
                                                        {{ !$hasCompletePhotos ? 'disabled' : '' }}>
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        Approve Pengembalian
                                                    </button>
                                                </form>
                                                @if(!$hasCompletePhotos)
                                                    <p class="text-xs text-red-600 text-center">Foto belum lengkap</p>
                                                @endif
                                            @elseif($rental->status === 'returned')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-600">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Dikembalikan
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                        <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-slate-900">Belum ada peminjaman</h3>
                                        <p class="mt-1 text-sm text-slate-500">Tidak ada data peminjaman untuk disetujui.</p>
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
            document.querySelectorAll('.rental-row').forEach(row => {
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
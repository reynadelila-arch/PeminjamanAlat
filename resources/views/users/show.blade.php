<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="{{ route('superadmin.users') }}" 
                   class="inline-flex items-center px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali
                </a>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    👤 Detail User
                </h2>
            </div>
            
            <div class="flex space-x-3">
                <a href="{{ route('users.edit', $user->id) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit User
                </a>
                
                @if($user->id !== Auth::id() && !$user->isSuperAdmin())
                    <form action="{{ route('superadmin.deleteUser', $user->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Hapus user {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')"
                                class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus User
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-10 px-6 max-w-screen-2xl mx-auto">
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- PROFILE CARD --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-slate-800 to-slate-700 px-8 py-6">
                <div class="flex items-center">
                    <div class="relative">
                        <div class="h-24 w-24 rounded-full border-4 border-white/30 bg-white/20 flex items-center justify-center overflow-hidden">
                            @if($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-4xl font-bold text-white">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>
                        @if($user->is_active)
                            <span class="absolute bottom-1 right-1 h-5 w-5 bg-green-500 border-4 border-white rounded-full"></span>
                        @endif
                    </div>
                    <div class="ml-6">
                        <h1 class="text-3xl font-bold text-white">{{ $user->name }}</h1>
                        <div class="flex items-center mt-2 text-white/80">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ $user->email }}
                        </div>
                    </div>
                    <div class="ml-auto">
                        @php
                            $roleBadge = [
                                'super_admin' => ['bg-yellow-400/20 text-yellow-300', '👑 Super Admin'],
                                'admin' => ['bg-blue-400/20 text-blue-300', '⚡ Admin'],
                                'user' => ['bg-green-400/20 text-green-300', '👤 User'],
                            ];
                            [$roleClass, $roleText] = $roleBadge[$user->role] ?? ['bg-slate-400/20 text-slate-300', $user->role];
                        @endphp
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium {{ $roleClass }}">
                            {{ $roleText }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-4 divide-x divide-slate-100">
                <div class="p-6 text-center">
                    <p class="text-2xl font-bold text-slate-800">{{ $totalRentals }}</p>
                    <p class="text-sm text-slate-500 mt-1">Total Peminjaman</p>
                </div>
                <div class="p-6 text-center">
                    <p class="text-2xl font-bold text-blue-600">{{ $activeRentals }}</p>
                    <p class="text-sm text-slate-500 mt-1">Sedang Dipinjam</p>
                </div>
                <div class="p-6 text-center">
                    <p class="text-2xl font-bold text-green-600">{{ $completedRentals }}</p>
                    <p class="text-sm text-slate-500 mt-1">Selesai</p>
                </div>
                <div class="p-6 text-center">
                    <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                    <p class="text-sm text-slate-500 mt-1">Total Pengeluaran</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-8">
            {{-- LEFT COLUMN: USER INFO --}}
            <div class="col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                        <h3 class="font-semibold text-slate-800">Informasi Personal</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="text-xs font-medium text-slate-400 uppercase">Nama Lengkap</label>
                            <p class="text-base font-medium text-slate-800 mt-1">{{ $user->name }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 uppercase">Email</label>
                            <div class="flex items-center mt-1">
                                <p class="text-base text-slate-800">{{ $user->email }}</p>
                                @if($user->email_verified_at)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Terverifikasi
                                    </span>
                                @else
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Belum Verifikasi
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 uppercase">Telepon</label>
                            <p class="text-base text-slate-800 mt-1">{{ $user->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 uppercase">Alamat</label>
                            <p class="text-base text-slate-800 mt-1">{{ $user->address ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-6">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                        <h3 class="font-semibold text-slate-800">Status Akun</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-600">Status Aktif</span>
                            @if($user->is_active)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <span class="w-1.5 h-1.5 bg-green-600 rounded-full mr-1.5"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                    <span class="w-1.5 h-1.5 bg-slate-600 rounded-full mr-1.5"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-600">Role</span>
                            <span class="text-sm font-medium text-slate-800">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-600">Bergabung</span>
                            <span class="text-sm text-slate-800">{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-600">Terakhir Update</span>
                            <span class="text-sm text-slate-800">{{ \Carbon\Carbon::parse($user->updated_at)->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: RENTAL HISTORY --}}
            <div class="col-span-2">
                {{-- PENDING RENTALS --}}
                @if($pendingRentals->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-slate-100 bg-yellow-50">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="font-semibold text-yellow-800">Peminjaman Menunggu Persetujuan ({{ $pendingRentals->count() }})</h3>
                        </div>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach($pendingRentals as $rental)
                        <div class="p-4 hover:bg-slate-50">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-medium text-slate-800">{{ $rental->tool->name }}</p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }} - 
                                        {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-medium">
                                    Menunggu
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- RECENT RENTALS --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                        <h3 class="font-semibold text-slate-800">Riwayat Peminjaman Terbaru</h3>
                    </div>
                    
                    @if($recentRentals->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-50 text-slate-600">
                                    <tr>
                                        <th class="px-6 py-3 text-left font-medium">Alat</th>
                                        <th class="px-6 py-3 text-left font-medium">Tanggal</th>
                                        <th class="px-6 py-3 text-left font-medium">Status</th>
                                        <th class="px-6 py-3 text-left font-medium">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($recentRentals as $rental)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-slate-800">{{ $rental->tool->name }}</p>
                                            <p class="text-xs text-slate-500">ID: #{{ $rental->id }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-sm text-slate-700">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</p>
                                            <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($rental->created_at)->diffForHumans() }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            @php
                                                $statusColor = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'active' => 'bg-green-100 text-green-800',
                                                    'returned' => 'bg-blue-100 text-blue-800',
                                                    'late' => 'bg-red-100 text-red-800',
                                                    'cancelled' => 'bg-slate-100 text-slate-800',
                                                ];
                                                $statusText = [
                                                    'pending' => 'Menunggu',
                                                    'active' => 'Aktif',
                                                    'returned' => 'Selesai',
                                                    'late' => 'Terlambat',
                                                    'cancelled' => 'Dibatalkan',
                                                ];
                                            @endphp
                                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor[$rental->status] ?? 'bg-slate-100 text-slate-800' }}">
                                                {{ $statusText[$rental->status] ?? $rental->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-medium text-slate-800">
                                                Rp {{ number_format($rental->total_cost ?? 0, 0, ',', '.') }}
                                            </p>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            <h3 class="mt-4 text-sm font-medium text-slate-900">Belum ada riwayat peminjaman</h3>
                            <p class="mt-2 text-sm text-slate-500">
                                User ini belum pernah melakukan peminjaman.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="{{ route('superadmin.admins') }}" 
                   class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Daftar Admin
                </a>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    @if($admin->isSuperAdmin())
                        👑 Detail Super Admin
                    @else
                        ⚡ Detail Admin
                    @endif
                </h2>
            </div>
            
            <div class="flex space-x-3">
                @if(!$admin->isSuperAdmin())
                    <form action="{{ route('superadmin.makeUser', $admin->id) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                onclick="return confirm('Turunkan {{ $admin->name }} menjadi User biasa?')"
                                class="inline-flex items-center px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg text-sm font-medium transition shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Turunkan Jadi User
                        </button>
                    </form>
                    
                    <form action="{{ route('superadmin.deleteUser', $admin->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Hapus admin {{ $admin->name }}? Tindakan ini tidak dapat dibatalkan.')"
                                class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-10 px-6 max-w-screen-2xl mx-auto">
        {{-- FLASH MESSAGES --}}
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

        {{-- PROFILE HEADER --}}
        <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-lg overflow-hidden mb-8">
            <div class="px-8 py-8">
                <div class="flex items-start">
                    {{-- AVATAR --}}
                    <div class="relative">
                        <div class="h-28 w-28 rounded-full border-4 border-white/20 bg-white/10 flex items-center justify-center overflow-hidden">
                            @if($admin->avatar)
                                <img src="{{ Storage::url($admin->avatar) }}" alt="" class="h-full w-full object-cover">
                            @else
                                <span class="text-5xl font-bold text-white">
                                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>
                        @if($admin->is_active)
                            <span class="absolute bottom-1 right-1 h-5 w-5 bg-green-500 border-4 border-slate-800 rounded-full"></span>
                        @endif
                    </div>
                    
                    {{-- INFO --}}
                    <div class="ml-8 flex-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <h1 class="text-3xl font-bold text-white">{{ $admin->name }}</h1>
                                <div class="flex items-center mt-2 space-x-4">
                                    <span class="flex items-center text-white/80">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        {{ $admin->email }}
                                    </span>
                                    @if($admin->email_verified_at)
                                        <span class="flex items-center text-green-300 bg-green-500/20 px-3 py-1 rounded-full text-xs">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Email Terverifikasi
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            {{-- ROLE BADGE --}}
                            @if($admin->isSuperAdmin())
                                <span class="px-6 py-3 bg-yellow-500/20 text-yellow-300 rounded-full text-lg font-semibold flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
                                    SUPER ADMIN
                                </span>
                            @else
                                <span class="px-6 py-3 bg-blue-500/20 text-blue-300 rounded-full text-lg font-semibold flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    ADMIN
                                </span>
                            @endif
                        </div>
                        
                        {{-- JOIN DATE --}}
                        <div class="mt-4 flex items-center text-white/60 text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Bergabung {{ \Carbon\Carbon::parse($admin->created_at)->format('d F Y') }}
                            ({{ \Carbon\Carbon::parse($admin->created_at)->diffForHumans() }})
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATISTICS CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Total Peminjaman</p>
                        <p class="text-2xl font-bold text-slate-800">{{ $totalRentals }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-50 rounded-lg">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Disetujui</p>
                        <p class="text-2xl font-bold text-green-600">{{ $approvedRentals }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-50 rounded-lg">
                        <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Pending</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $pendingRentals }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-red-50 rounded-lg">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Ditolak</p>
                        <p class="text-2xl font-bold text-red-600">{{ $rejectedRentals }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-50 rounded-lg">
                        <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Tools Dikelola</p>
                        <p class="text-2xl font-bold text-slate-800">{{ $toolsManaged }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- LEFT COLUMN - PERSONAL INFO --}}
            <div class="col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
                        <h3 class="font-semibold text-slate-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Informasi Personal
                        </h3>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <label class="text-xs font-medium text-slate-400 uppercase tracking-wider">Nama Lengkap</label>
                            <p class="text-base font-semibold text-slate-800 mt-1">{{ $admin->name }}</p>
                        </div>
                        
                        <div>
                            <label class="text-xs font-medium text-slate-400 uppercase tracking-wider">Email</label>
                            <p class="text-base text-slate-800 mt-1 break-all">{{ $admin->email }}</p>
                        </div>
                        
                        <div>
                            <label class="text-xs font-medium text-slate-400 uppercase tracking-wider">Telepon</label>
                            <p class="text-base text-slate-800 mt-1">{{ $admin->phone ?? '-' }}</p>
                        </div>
                        
                        <div>
                            <label class="text-xs font-medium text-slate-400 uppercase tracking-wider">Alamat</label>
                            <p class="text-base text-slate-800 mt-1">{{ $admin->address ?? '-' }}</p>
                        </div>
                        
                        <div>
                            <label class="text-xs font-medium text-slate-400 uppercase tracking-wider">Status Akun</label>
                            <div class="mt-2">
                                @if($admin->is_active)
                                    <span class="px-3 py-1.5 bg-green-100 text-green-700 rounded-full text-xs font-medium inline-flex items-center">
                                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1.5 bg-slate-100 text-slate-700 rounded-full text-xs font-medium inline-flex items-center">
                                        <span class="w-2 h-2 bg-slate-600 rounded-full mr-2"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="pt-4 border-t border-slate-100">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">ID User:</span>
                                <span class="font-mono text-slate-800">#{{ $admin->id }}</span>
                            </div>
                            <div class="flex justify-between text-sm mt-2">
                                <span class="text-slate-500">Terakhir Login:</span>
                                <span class="text-slate-800">{{ $admin->last_login_at ? \Carbon\Carbon::parse($admin->last_login_at)->diffForHumans() : 'Belum pernah' }}</span>
                            </div>
                            <div class="flex justify-between text-sm mt-2">
                                <span class="text-slate-500">Diperbarui:</span>
                                <span class="text-slate-800">{{ \Carbon\Carbon::parse($admin->updated_at)->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- ADDITIONAL INFO CARD --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mt-6">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
                        <h3 class="font-semibold text-slate-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Informasi Tambahan
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Email Verification</span>
                            @if($admin->email_verified_at)
                                <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                    Verified {{ \Carbon\Carbon::parse($admin->email_verified_at)->diffForHumans() }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                                    Unverified
                                </span>
                            @endif
                        </div>
                        
                        @if($admin->role === 'admin')
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Tools Managed</span>
                            <span class="font-semibold text-slate-800">{{ $toolsManaged }} items</span>
                        </div>
                        @endif
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Total Rentals</span>
                            <span class="font-semibold text-slate-800">{{ $totalRentals }} transactions</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN - ACTIVITY & RENTAL HISTORY --}}
            <div class="col-span-2">
                {{-- RECENT RENTALS --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                        <h3 class="font-semibold text-slate-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Riwayat Peminjaman Terbaru
                        </h3>
                        <span class="text-xs text-slate-500">Total {{ $totalRentals }} peminjaman</span>
                    </div>
                    
                    @if($recentRentals->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tool</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Approval</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach($recentRentals as $rental)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-slate-800">{{ $rental->tool->name ?? 'Unknown' }}</p>
                                            <p class="text-xs text-slate-500">ID: #{{ $rental->id }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-sm text-slate-700">{{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}</p>
                                            <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($rental->created_at)->diffForHumans() }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            @php
                                                $statusColor = [
                                                    'active' => 'bg-green-100 text-green-700',
                                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'returned' => 'bg-blue-100 text-blue-700',
                                                    'late' => 'bg-red-100 text-red-700',
                                                    'cancelled' => 'bg-slate-100 text-slate-700',
                                                ];
                                                $statusText = [
                                                    'active' => 'Aktif',
                                                    'pending' => 'Menunggu',
                                                    'returned' => 'Selesai',
                                                    'late' => 'Terlambat',
                                                    'cancelled' => 'Dibatalkan',
                                                ];
                                            @endphp
                                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColor[$rental->status] ?? 'bg-slate-100' }}">
                                                {{ $statusText[$rental->status] ?? $rental->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @php
                                                $approvalColor = [
                                                    'approved' => 'bg-green-100 text-green-700',
                                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'rejected' => 'bg-red-100 text-red-700',
                                                ];
                                            @endphp
                                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $approvalColor[$rental->approval_status] ?? 'bg-slate-100' }}">
                                                {{ ucfirst($rental->approval_status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if($totalRentals > 10)
                            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 text-right">
                                <span class="text-xs text-slate-500">Menampilkan 10 dari {{ $totalRentals }} peminjaman</span>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            <h3 class="mt-4 text-sm font-medium text-slate-900">Belum ada riwayat peminjaman</h3>
                            <p class="mt-2 text-sm text-slate-500">
                                Admin ini belum memiliki aktivitas peminjaman.
                            </p>
                        </div>
                    @endif
                </div>
                
                {{-- QUICK ACTIONS --}}
                @if(!$admin->isSuperAdmin())
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mt-6">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
                        <h3 class="font-semibold text-slate-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            Quick Actions
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="flex space-x-4">
                            <a href="{{ route('users.edit', $admin->id) }}" 
                               class="flex-1 inline-flex items-center justify-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit Profile
                            </a>
                            
                            @if(!$admin->email_verified_at)
                            <form action="{{ route('users.verifyEmail', $admin->id) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="w-full inline-flex items-center justify-center px-4 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Verifikasi Email
                                </button>
                            </form>
                            @endif
                            
                            <form action="{{ route('users.toggleStatus', $admin->id) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="w-full inline-flex items-center justify-center px-4 py-3 {{ $admin->is_active ? 'bg-orange-600 hover:bg-orange-700' : 'bg-green-600 hover:bg-green-700' }} text-white rounded-lg text-sm font-medium transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                    </svg>
                                    {{ $admin->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
  
    {{-- SUPERADMIN QUICK STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total Users Card -->
        <div class="glass-card overflow-hidden rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-gradient-to-br from-violet-100 to-purple-100 rounded-md p-3">
                    <svg class="h-6 w-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-slate-500">Total Users</p>
                    <p class="text-2xl font-semibold text-slate-800">{{ $totalUsers ?? 0 }}</p>
                </div>
            </div>
            <div class="mt-2 flex gap-2 text-xs">
                <span class="px-2 py-1 bg-violet-50 text-violet-700 rounded-full">👑 {{ $totalSuperAdmins ?? 0 }} SuperAdmin</span>
                <span class="px-2 py-1 bg-purple-50 text-purple-700 rounded-full">🛡️ {{ $totalAdmins ?? 0 }} Admin</span>
            </div>
        </div>

        <!-- Total Tools Card -->
        <div class="glass-card overflow-hidden rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-gradient-to-br from-purple-100 to-pink-100 rounded-md p-3">
                    <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-slate-500">Total Alat</p>
                    <p class="text-2xl font-semibold text-slate-800">{{ $totalTools ?? 0 }}</p>
                </div>
            </div>
            <div class="mt-2 grid grid-cols-2 gap-2 text-xs">
                <span class="px-2 py-1 bg-purple-50 text-purple-700 rounded-full text-center">{{ $availableTools ?? 0 }} Tersedia</span>
                <span class="px-2 py-1 bg-pink-50 text-pink-700 rounded-full text-center">{{ ($totalTools ?? 0) - ($availableTools ?? 0) }} Dipinjam</span>
            </div>
        </div>

        <!-- Total Rentals Card -->
        <div class="glass-card overflow-hidden rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-gradient-to-br from-pink-100 to-rose-100 rounded-md p-3">
                    <svg class="h-6 w-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-slate-500">Total Peminjaman</p>
                    <p class="text-2xl font-semibold text-slate-800">{{ $totalRentals ?? 0 }}</p>
                </div>
            </div>
            <div class="mt-2 grid grid-cols-3 gap-1 text-xs">
                <span class="px-2 py-1 bg-green-50 text-green-700 rounded-full text-center">📊 {{ $completedRentals ?? 0 }} Selesai</span>
                <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded-full text-center">📌 {{ $activeRentals ?? 0 }} Aktif</span>
                <span class="px-2 py-1 bg-amber-50 text-amber-700 rounded-full text-center">⚠️ {{ $lateRentals ?? 0 }} Terlambat</span>
            </div>
        </div>

        <!-- Total Categories Card -->
        <div class="glass-card overflow-hidden rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-gradient-to-br from-fuchsia-100 to-violet-100 rounded-md p-3">
                    <svg class="h-6 w-6 text-fuchsia-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-slate-500">Total Kategori</p>
                    <p class="text-2xl font-semibold text-slate-800">{{ $totalCategories ?? 0 }}</p>
                </div>
            </div>
            <div class="mt-2 flex items-center gap-2 text-xs">
                <span class="px-2 py-1 bg-fuchsia-50 text-fuchsia-700 rounded-full">📁 {{ $categoriesWithTools ?? 0 }} Kategori dengan alat</span>
            </div>
        </div>
    </div>

    {{-- SYSTEM OVERVIEW & ANALYTICS WITH CALENDAR --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- MAIN CHART --}}
        <div class="lg:col-span-2 glass-card overflow-hidden rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-800">📈 Tren Peminjaman 6 Bulan Terakhir</h3>
                <div class="flex gap-2">
                    <select id="chartYear" class="text-xs border border-slate-200 rounded-lg px-2 py-1 bg-white/50">
                        <option value="{{ date('Y') }}">{{ date('Y') }}</option>
                        <option value="{{ date('Y')-1 }}">{{ date('Y')-1 }}</option>
                    </select>
                </div>
            </div>
            <div style="height: 300px;">
                <canvas id="mainRentalChart"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-3 gap-4 text-center text-sm">
                <div class="p-3 bg-gradient-to-br from-violet-50 to-purple-50 rounded-lg">
                    <p class="text-slate-500">Rata-rata/bulan</p>
                    <p class="text-2xl font-bold text-slate-800">{{ round(collect($monthlyRentals ?? [])->avg(), 1) }}</p>
                </div>
                <div class="p-3 bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg">
                    <p class="text-slate-500">Total tahun ini</p>
                    <p class="text-2xl font-bold text-slate-800">{{ collect($monthlyRentals ?? [])->sum() }}</p>
                </div>
                <div class="p-3 bg-gradient-to-br from-pink-50 to-rose-50 rounded-lg">
                    <p class="text-slate-500">Peak bulan</p>
                    <p class="text-2xl font-bold text-slate-800">{{ collect($monthlyRentals ?? [])->max() }}</p>
                </div>
            </div>
        </div>

        {{-- CALENDAR --}}
        <div class="glass-card overflow-hidden rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-slate-800">📅 Kalender Peminjaman</h3>
                <span class="text-xs bg-gradient-to-r from-violet-100 to-purple-100 text-purple-700 px-3 py-1 rounded-full">{{ \Carbon\Carbon::now()->format('F Y') }}</span>
            </div>

            <div class="mb-4">
                <div class="grid grid-cols-7 gap-1 mb-2 text-center">
                    @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $day)
                    <div class="text-xs font-medium text-slate-500 py-1">{{ $day }}</div>
                    @endforeach
                </div>

                <div class="grid grid-cols-7 gap-1 text-center">
                    @php
                        $today = \Carbon\Carbon::now();
                        $firstDay = $today->copy()->firstOfMonth();
                        $startDay = $firstDay->dayOfWeek;
                        $daysInMonth = $today->daysInMonth;
                        
                        // Sample data - in production, you'd get this from your controller
                        $rentalDays = [5, 12, 15, 18, 22, 25, 28]; // Days with active rentals
                    @endphp

                    @for($i = 0; $i < $startDay; $i++)
                        <div class="h-8"></div>
                    @endfor

                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $date = $today->copy()->day($day);
                            $isToday = $date->isToday();
                            $hasRentals = in_array($day, $rentalDays);
                        @endphp

                        <div class="relative">
                            <div class="h-8 w-8 mx-auto flex items-center justify-center rounded-full text-sm
                                @if($isToday) bg-gradient-to-br from-violet-500 to-purple-500 text-white font-semibold shadow-md
                                @elseif($hasRentals) bg-green-100 text-green-700 font-medium
                                @else text-slate-700 @endif">
                                {{ $day }}
                            </div>
                            @if($hasRentals && !$isToday)
                                <div class="absolute -top-1 -right-1 w-2 h-2 bg-green-500 rounded-full"></div>
                            @endif
                        </div>
                    @endfor
                </div>
            </div>

            <div class="space-y-3 text-sm mt-6">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-gradient-to-br from-violet-500 to-purple-500"></div>
                    <span class="text-slate-600">Hari ini</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-green-400"></div>
                    <span class="text-slate-600">Ada peminjaman aktif</span>
                </div>
                <div class="mt-4 p-3 bg-gradient-to-r from-violet-50 to-purple-50 rounded-xl border border-purple-100">
                    <p class="text-sm font-medium text-purple-800">📌 Hari ini: {{ $activeRentalsToday ?? 0 }} peminjaman aktif</p>
                    <p class="text-xs text-purple-600 mt-1">Besok: {{ $rentalsTomorrow ?? 0 }} akan dimulai</p>
                </div>
            </div>
        </div>
    </div>

    {{-- SYSTEM HEALTH & QUICK STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="glass-card overflow-hidden rounded-lg p-4">
            <div class="flex justify-between items-start mb-3">
                <p class="text-sm font-medium text-slate-500">🔧 System Health</p>
                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Online</span>
            </div>
            
            <div class="space-y-3">
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-500">Utilisasi Alat</span>
                        <span class="font-semibold {{ ($utilizationRate ?? 0) > 70 ? 'text-amber-600' : 'text-green-600' }}">
                            {{ $utilizationRate ?? 0 }}%
                        </span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="h-2 rounded-full {{ ($utilizationRate ?? 0) > 70 ? 'bg-amber-500' : 'bg-green-500' }}" 
                             style="width: {{ $utilizationRate ?? 0 }}%"></div>
                    </div>
                </div>
                
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-500">User Aktif (30 hari)</span>
                        <span class="font-semibold">{{ $activeUsersLast30Days ?? 0 }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="h-2 rounded-full bg-violet-500" 
                             style="width: {{ (($activeUsersLast30Days ?? 0) / max(($totalUsers ?? 1), 1)) * 100 }}%"></div>
                    </div>
                </div>
                
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-500">Return On Time</span>
                        <span class="font-semibold">{{ $onTimeReturnRate ?? 100 }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="h-2 rounded-full {{ ($onTimeReturnRate ?? 100) < 80 ? 'bg-amber-500' : 'bg-green-500' }}" 
                             style="width: {{ $onTimeReturnRate ?? 100 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card overflow-hidden rounded-lg p-4">
            <p class="text-sm text-slate-500 mb-3">📊 Top 3 User Paling Aktif</p>
            @forelse(($topUsers ?? []) as $index => $user)
            <div class="flex items-center justify-between py-2 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-gradient-to-br from-violet-100 to-purple-100 text-purple-600 text-xs flex items-center justify-center font-bold">
                        {{ $index + 1 }}
                    </span>
                    <span class="text-sm text-slate-700">{{ $user->name }}</span>
                </div>
                <span class="text-xs font-semibold text-purple-600">{{ $user->rentals_count ?? 0 }}x</span>
            </div>
            @empty
            <p class="text-sm text-slate-400 text-center py-2">Tidak ada data</p>
            @endforelse
        </div>

        <div class="glass-card overflow-hidden rounded-lg p-4">
            <p class="text-sm text-slate-500 mb-3">🔧 Top 3 Alat Dipinjam</p>
            @forelse(($topTools ?? []) as $index => $tool)
            <div class="flex items-center justify-between py-2 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-gradient-to-br from-purple-100 to-pink-100 text-pink-600 text-xs flex items-center justify-center font-bold">
                        {{ $index + 1 }}
                    </span>
                    <span class="text-sm text-slate-700">{{ $tool->name }}</span>
                </div>
                <span class="text-xs font-semibold text-pink-600">{{ $tool->rentals_count ?? 0 }}x</span>
            </div>
            @empty
            <p class="text-sm text-slate-400 text-center py-2">Tidak ada data</p>
            @endforelse
        </div>

        <div class="glass-card overflow-hidden rounded-lg p-4">
            <p class="text-sm text-slate-500 mb-3">⚠️ Peminjaman Terlambat</p>
            @forelse(($recentLateRentals ?? []) as $rental)
            <div class="py-2 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                <p class="text-sm text-slate-700">{{ $rental->user->name ?? '-' }}</p>
                <p class="text-xs text-slate-500">{{ $rental->tool->name ?? '-' }} • {{ isset($rental->end_date) ? $rental->end_date->diffForHumans() : '-' }}</p>
            </div>
            @empty
            <p class="text-sm text-slate-400 text-center py-2">Tidak ada keterlambatan</p>
            @endforelse
        </div>
    </div>

    {{-- PENDING APPROVALS & RETURN REQUESTS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- PENDING APPROVALS --}}
        <div class="glass-card overflow-hidden rounded-lg">
            <div class="px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-amber-100 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <h3 class="font-semibold text-slate-800">⏳ Pending Approvals</h3>
                    <span class="px-2 py-0.5 bg-amber-200 text-amber-800 rounded-full text-xs">{{ $pendingRentals ?? 0 }}</span>
                </div>
                <a href="{{ route('rentals.index', ['status' => 'pending']) }}" class="text-xs text-amber-600 hover:underline">View All →</a>
            </div>
            
            @if(($pendingApprovals ?? collect())->count() > 0)
                <div class="divide-y divide-slate-100">
                    @foreach($pendingApprovals ?? [] as $rental)
                    <div class="px-6 py-4 hover:bg-amber-50/30 transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-400 flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($rental->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-slate-800">{{ $rental->user->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $rental->user->email ?? '-' }}</p>
                                </div>
                            </div>
                            <span class="text-xs text-slate-400">{{ isset($rental->created_at) ? $rental->created_at->diffForHumans() : '-' }}</span>
                        </div>
                        
                        <div class="ml-13 pl-13">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-slate-700">{{ $rental->tool->name ?? '-' }} <span class="text-slate-400">x{{ $rental->quantity ?? 0 }}</span></p>
                                    <p class="text-xs text-slate-500">
                                        {{ isset($rental->start_date) ? $rental->start_date->format('d/m/Y') : '-' }} - {{ isset($rental->end_date) ? $rental->end_date->format('d/m/Y') : '-' }}
                                    </p>
                                </div>
                                <div class="flex gap-2">
                                    <form action="{{ route('rentals.approve', $rental) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="px-3 py-1 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-xs rounded-full hover:shadow-md transition">
                                            Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('rentals.reject', $rental) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="px-3 py-1 bg-slate-200 text-slate-600 text-xs rounded-full hover:bg-gradient-to-r hover:from-red-500 hover:to-rose-500 hover:text-white transition">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="p-8 text-center text-slate-400">Tidak ada pending approvals</p>
            @endif
        </div>

        {{-- RETURN APPROVALS --}}
        <div class="glass-card overflow-hidden rounded-lg">
            <div class="px-6 py-4 bg-gradient-to-r from-fuchsia-50 to-purple-50 border-b border-fuchsia-100 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <h3 class="font-semibold text-slate-800">🔄 Return Requests</h3>
                    <span class="px-2 py-0.5 bg-fuchsia-200 text-fuchsia-800 rounded-full text-xs">{{ $waitingReturn ?? 0 }}</span>
                </div>
                <a href="{{ route('rentals.index', ['status' => 'waiting_return_approval']) }}" class="text-xs text-fuchsia-600 hover:underline">View All →</a>
            </div>
            
            @if(($returnApprovals ?? collect())->count() > 0)
                <div class="divide-y divide-slate-100">
                    @foreach($returnApprovals ?? [] as $rental)
                    <div class="px-6 py-4 hover:bg-fuchsia-50/30 transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-fuchsia-400 to-purple-400 flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($rental->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-slate-800">{{ $rental->user->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $rental->tool->name ?? '-' }} x{{ $rental->quantity ?? 0 }}</p>
                                </div>
                            </div>
                            <span class="text-xs {{ isset($rental->end_date) && $rental->end_date->isPast() ? 'text-red-500' : 'text-slate-400' }}">
                                Due: {{ isset($rental->end_date) ? $rental->end_date->format('d/m/Y') : '-' }}
                            </span>
                        </div>
                        
                        <div class="flex justify-end">
                            <form action="{{ route('rentals.completeReturn', $rental) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="px-4 py-1.5 bg-gradient-to-r from-fuchsia-500 to-purple-500 text-white text-xs rounded-full hover:shadow-md transition">
                                    Confirm Return
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="p-8 text-center text-slate-400">Tidak ada return requests</p>
            @endif
        </div>
    </div>

    {{-- RECENT ACTIVITIES & USER MANAGEMENT --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- RECENT RENTALS --}}
        <div class="lg:col-span-2 glass-card overflow-hidden rounded-lg">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-semibold text-slate-800">📋 Recent Rentals</h3>
                <a href="{{ route('rentals.index') }}" class="text-xs text-purple-600 hover:underline">View All →</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-violet-50 to-purple-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tool</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse(($recentRentals ?? []) as $rental)
                        <tr class="hover:bg-violet-50/30 transition">
                            <td class="px-6 py-3">
                                <p class="font-medium text-slate-700">{{ $rental->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $rental->user->email ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-3 text-slate-600">{{ $rental->tool->name ?? '-' }}</td>
                            <td class="px-6 py-3">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'approved' => 'bg-blue-100 text-blue-700',
                                        'active' => 'bg-green-100 text-green-700',
                                        'late' => 'bg-red-100 text-red-700',
                                        'returned' => 'bg-purple-100 text-purple-700',
                                        'waiting_return_approval' => 'bg-fuchsia-100 text-fuchsia-700',
                                    ];
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs {{ $statusColors[$rental->status] ?? 'bg-slate-100' }}">
                                    {{ str_replace('_', ' ', $rental->status ?? '-') }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-xs text-slate-400">
                                {{ isset($rental->created_at) ? $rental->created_at->format('d/m/Y H:i') : '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400">Tidak ada data recent rentals</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- RECENT USERS & ACTIVITY --}}
        <div class="glass-card overflow-hidden rounded-lg">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-semibold text-slate-800">👥 New Users</h3>
                <a href="{{ route('users.index') }}" class="text-xs text-purple-600 hover:underline">Manage →</a>
            </div>
            
            <div class="divide-y divide-slate-100">
                @forelse(($recentUsers ?? []) as $user)
                <div class="px-6 py-3 flex items-center justify-between hover:bg-violet-50/30 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-400 to-purple-400 flex items-center justify-center text-white text-sm font-bold">
                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-700">{{ $user->name ?? '-' }}</p>
                            <p class="text-xs text-slate-400">{{ $user->email ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs px-2 py-0.5 rounded-full 
                            {{ isset($user->role) && $user->role === 'superadmin' ? 'bg-pink-100 text-pink-700' : 
                               (isset($user->role) && $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-slate-100 text-slate-600') }}">
                            {{ $user->role ?? 'user' }}
                        </span>
                        <p class="text-xs text-slate-400 mt-1">{{ isset($user->created_at) ? $user->created_at->diffForHumans() : '-' }}</p>
                    </div>
                </div>
                @empty
                <p class="p-4 text-center text-slate-400">Tidak ada user baru</p>
                @endforelse
            </div>

            {{-- QUICK ACTIONS FOR SUPERADMIN --}}
            <div class="p-4 bg-gradient-to-r from-violet-50 to-purple-50 border-t border-purple-100">
                <p class="text-xs font-medium text-purple-700 mb-2">⚡ SuperAdmin Actions</p>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('users.create', ['role' => 'admin']) }}" 
                       class="px-3 py-1.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white text-xs rounded-lg text-center hover:shadow-md transition">
                        + Add Admin
                    </a>
                    <a href="{{ route('users.create', ['role' => 'superadmin']) }}" 
                       class="px-3 py-1.5 bg-gradient-to-r from-pink-600 to-rose-600 text-white text-xs rounded-lg text-center hover:shadow-md transition">
                        + Add SuperAdmin
                    </a>
                    <a href="{{ route('tools.create') }}" 
                       class="px-3 py-1.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-xs rounded-lg text-center hover:shadow-md transition">
                        + Add Tool
                    </a>
                    <a href="{{ route('categories.index') }}" 
                       class="px-3 py-1.5 bg-gradient-to-r from-fuchsia-600 to-pink-600 text-white text-xs rounded-lg text-center hover:shadow-md transition">
                        Manage Categories
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- EXPORT & SYSTEM TOOLS --}}
    <div class="glass-card overflow-hidden rounded-lg p-6 mb-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">📥 Export & System Tools</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 border border-slate-200 rounded-lg bg-white/50">
                <p class="text-sm font-medium text-slate-700 mb-3">📊 Rental Reports</p>
                <div class="space-y-2">
                    <a href="{{ route('export.rentals.excel') }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-green-50 to-emerald-50 text-green-700 text-xs rounded-lg hover:from-green-100 hover:to-emerald-100 transition text-center">
                        Excel - All Rentals
                    </a>
                    <a href="{{ route('export.rentals.excel', ['status' => 'active']) }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 text-xs rounded-lg hover:from-blue-100 hover:to-indigo-100 transition text-center">
                        Excel - Active Rentals
                    </a>
                    <a href="{{ route('export.rentals.excel', ['status' => 'late']) }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-amber-50 to-orange-50 text-amber-700 text-xs rounded-lg hover:from-amber-100 hover:to-orange-100 transition text-center">
                        Excel - Late Rentals
                    </a>
                    <a href="{{ route('export.rentals.pdf') }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-rose-50 to-pink-50 text-rose-700 text-xs rounded-lg hover:from-rose-100 hover:to-pink-100 transition text-center">
                        PDF - Complete Report
                    </a>
                </div>
            </div>

            <div class="p-4 border border-slate-200 rounded-lg bg-white/50">
                <p class="text-sm font-medium text-slate-700 mb-3">👥 User Reports</p>
                <div class="space-y-2">
                    <a href="{{ route('export.users.excel') }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-violet-50 to-purple-50 text-purple-700 text-xs rounded-lg hover:from-violet-100 hover:to-purple-100 transition text-center">
                        Excel - All Users
                    </a>
                    <a href="{{ route('export.users.excel', ['role' => 'admin']) }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-pink-50 to-rose-50 text-pink-700 text-xs rounded-lg hover:from-pink-100 hover:to-rose-100 transition text-center">
                        Excel - Admins
                    </a>
                    <a href="{{ route('export.users.excel', ['role' => 'user']) }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-indigo-50 to-blue-50 text-indigo-700 text-xs rounded-lg hover:from-indigo-100 hover:to-blue-100 transition text-center">
                        Excel - Regular Users
                    </a>
                </div>
            </div>

            <div class="p-4 border border-slate-200 rounded-lg bg-white/50">
                <p class="text-sm font-medium text-slate-700 mb-3">🔧 Tools Reports</p>
                <div class="space-y-2">
                    <a href="{{ route('export.tools.excel') }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-fuchsia-50 to-pink-50 text-fuchsia-700 text-xs rounded-lg hover:from-fuchsia-100 hover:to-pink-100 transition text-center">
                        Excel - All Tools
                    </a>
                    <a href="{{ route('export.tools.excel', ['status' => 'available']) }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-emerald-50 to-green-50 text-emerald-700 text-xs rounded-lg hover:from-emerald-100 hover:to-green-100 transition text-center">
                        Excel - Available Tools
                    </a>
                    <a href="{{ route('export.tools.excel', ['status' => 'borrowed']) }}" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-amber-50 to-orange-50 text-amber-700 text-xs rounded-lg hover:from-amber-100 hover:to-orange-100 transition text-center">
                        Excel - Borrowed Tools
                    </a>
                </div>
            </div>

            <div class="p-4 border border-slate-200 rounded-lg bg-white/50">
                <p class="text-sm font-medium text-slate-700 mb-3">⚙️ System Tools</p>
                <div class="space-y-2">
                    <a href="#" onclick="clearCache()" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-slate-50 to-gray-50 text-slate-700 text-xs rounded-lg hover:from-slate-100 hover:to-gray-100 transition text-center">
                        🔄 Clear System Cache
                    </a>
                    <a href="#" onclick="backupDatabase()" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-slate-50 to-gray-50 text-slate-700 text-xs rounded-lg hover:from-slate-100 hover:to-gray-100 transition text-center">
                        💾 Backup Database
                    </a>
                    <a href="#" 
                       class="block w-full px-3 py-2 bg-gradient-to-r from-slate-50 to-gray-50 text-slate-700 text-xs rounded-lg hover:from-slate-100 hover:to-gray-100 transition text-center opacity-75 cursor-not-allowed" 
                       onclick="alert('Fitur Activity Logs sedang dalam pengembangan'); return false;">
                        📋 View Activity Logs (Coming Soon)
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- SYSTEM INFO --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs text-slate-400">
        <div class="flex items-center gap-2">
            <span>🕒 Last updated: {{ now()->format('d M Y H:i:s') }}</span>
        </div>
        <div class="flex items-center gap-2">
            <span>📊 Total Records: {{ (($totalUsers ?? 0) + ($totalTools ?? 0) + ($totalRentals ?? 0) + ($totalCategories ?? 0)) }}</span>
        </div>
        <div class="flex items-center gap-2">
            <span>💾 DB Size: {{ $databaseSize ?? '~10MB' }}</span>
        </div>
    </div>

    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 4px 20px rgba(139, 92, 246, 0.08), 0 1px 4px rgba(0,0,0,0.02);
        }
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 8px 30px rgba(139, 92, 246, 0.12), 0 2px 8px rgba(0,0,0,0.05);
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Main Rental Chart
            const ctx = document.getElementById('mainRentalChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($months ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) !!},
                    datasets: [{
                        label: 'Total Peminjaman',
                        data: {!! json_encode($monthlyRentals ?? [0,0,0,0,0,0]) !!},
                        borderColor: '#8b5cf6',
                        backgroundColor: function(context) {
                            const chart = context.chart;
                            const {ctx, chartArea} = chart;
                            if (!chartArea) return 'rgba(139, 92, 246, 0.1)';
                            const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                            gradient.addColorStop(0, 'rgba(139, 92, 246, 0.3)');
                            gradient.addColorStop(0.5, 'rgba(236, 72, 153, 0.15)');
                            gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');
                            return gradient;
                        },
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#8b5cf6',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(139, 92, 246, 0.9)',
                            padding: 10,
                            cornerRadius: 8,
                            titleFont: { size: 12, weight: 'bold' },
                            bodyFont: { size: 11 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                color: '#94a3b8',
                                font: { size: 10 }
                            },
                            grid: {
                                color: 'rgba(139, 92, 246, 0.05)'
                            },
                            border: {
                                dash: [4, 4]
                            }
                        },
                        x: {
                            ticks: {
                                color: '#94a3b8',
                                font: { size: 10 }
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });

        // System tools functions
        function clearCache() {
            if(confirm('Clear system cache? This may temporarily affect performance.')) {
                fetch('/admin/clear-cache', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }})
                    .then(response => response.json())
                    .then(data => alert(data.message));
            }
        }

        function backupDatabase() {
            if(confirm('Create database backup?')) {
                window.location.href = '/admin/backup-database';
            }
        }
    </script>
</x-app-layout>
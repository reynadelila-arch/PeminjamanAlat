<x-app-layout>


        {{-- TOMBOL EXPORT --}}
<div class="flex flex-wrap items-center gap-3 mb-6">
    <span class="text-sm font-semibold text-slate-700 bg-white/80 px-4 py-2 rounded-full shadow-sm">
        📥 Export Data
    </span>
    <div class="flex flex-wrap gap-2 flex-1">
        <a href="{{ route('export.rentals.excel') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-xs font-medium rounded-full hover:shadow-lg hover:-translate-y-0.5 transition-all whitespace-nowrap">
            📊 Excel Peminjaman
        </a>
        <a href="{{ route('export.rentals.pdf') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-500 to-rose-600 text-white text-xs font-medium rounded-full hover:shadow-lg hover:-translate-y-0.5 transition-all whitespace-nowrap">
            📄 PDF Peminjaman
        </a>
        <a href="{{ route('export.rentals.excel', ['status' => 'active']) }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-xs font-medium rounded-full hover:shadow-lg hover:-translate-y-0.5 transition-all whitespace-nowrap">
            📊 Excel Aktif
        </a>
        <a href="{{ route('export.rentals.excel', ['status' => 'late']) }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-red-500 text-white text-xs font-medium rounded-full hover:shadow-lg hover:-translate-y-0.5 transition-all whitespace-nowrap">
            📊 Excel Terlambat
        </a>
        <a href="{{ route('export.users.excel') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-violet-500 to-purple-600 text-white text-xs font-medium rounded-full hover:shadow-lg hover:-translate-y-0.5 transition-all whitespace-nowrap">
            👥 Excel Users
        </a>
        <a href="{{ route('export.tools.excel') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-fuchsia-500 to-pink-600 text-white text-xs font-medium rounded-full hover:shadow-lg hover:-translate-y-0.5 transition-all whitespace-nowrap">
            🔧 Excel Alat
        </a>
    </div>
</div>

        {{-- STATISTIK UTAMA --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            @php
                $mainStats = [
                    ['label'=>'Total User',      'value'=>$totalUsers ?? 0,       'icon'=>'👥', 'gradient'=>'from-violet-500 to-purple-600', 'route'=>'users.index'],
                    ['label'=>'Total Alat',      'value'=>$totalTools ?? 0,       'icon'=>'🔧', 'gradient'=>'from-purple-500 to-pink-500',   'route'=>'tools.index'],
                    ['label'=>'Total Peminjaman','value'=>$totalRentals ?? 0,     'icon'=>'📋', 'gradient'=>'from-pink-500 to-rose-500',     'route'=>'rentals.index'],
                    ['label'=>'Kategori',        'value'=>$totalCategories ?? 0,  'icon'=>'📁', 'gradient'=>'from-fuchsia-500 to-violet-500','route'=>'categories.index'],
                    ['label'=>'Total Foto',      'value'=>$allPhotos ?? 0,        'icon'=>'🖼️', 'gradient'=>'from-indigo-500 to-purple-500', 'route'=>'tool_photo.index'],
                    ['label'=>'Foto Terpakai',   'value'=>$rentalsWithPhotos ?? 0,'icon'=>'📸', 'gradient'=>'from-rose-400 to-pink-600',     'route'=>'rentals.index'],
                ];
            @endphp
            @foreach($mainStats as $s)
            <a href="{{ Route::has($s['route']) ? route($s['route']) : '#' }}"
               class="stat-card group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br {{ $s['gradient'] }} text-white shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="absolute -top-4 -right-4 text-6xl opacity-20 group-hover:opacity-30 transition-opacity">{{ $s['icon'] }}</div>
                <p class="text-xs font-medium text-white/80 uppercase tracking-wider">{{ $s['label'] }}</p>
                <p class="text-3xl font-bold mt-1">{{ $s['value'] }}</p>
                <p class="text-xs text-white/60 mt-1">Kelola →</p>
            </a>
            @endforeach
        </div>

        {{-- DIAGRAM DAN KALENDER --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            {{-- DIAGRAM PEMINJAMAN BULANAN --}}
            <div class="glass-card p-6 lg:col-span-2 rounded-2xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-semibold text-slate-800">📊 Peminjaman Per Bulan {{ date('Y') }}</h3>
                    <span class="text-xs bg-purple-100 text-purple-600 px-3 py-1 rounded-full">Tahunan</span>
                </div>
                <div style="height: 280px; position: relative;">
                    <canvas id="monthlyRentalChart"></canvas>
                </div>
            </div>

            {{-- KALENDER SEDERHANA --}}
            <div class="glass-card p-6 rounded-2xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-semibold text-slate-800">📅 Kalender Peminjaman</h3>
                    <span class="text-xs bg-pink-100 text-pink-600 px-3 py-1 rounded-full">{{ \Carbon\Carbon::now()->format('F Y') }}</span>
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

                            $dailyRentalCounts = [];
                            for ($day = 1; $day <= $daysInMonth; $day++) {
                                $date = $today->copy()->day($day);
                                $dailyRentalCounts[$day] = \App\Models\Rental::whereDate('start_date', '<=', $date)
                                    ->whereDate('end_date', '>=', $date)
                                    ->where('approval_status', 'approved')
                                    ->whereNotIn('status', ['returned'])
                                    ->count();
                            }
                        @endphp

                        @for($i = 0; $i < $startDay; $i++)
                            <div class="h-8"></div>
                        @endfor

                        @for($day = 1; $day <= $daysInMonth; $day++)
                            @php
                                $date = $today->copy()->day($day);
                                $isToday = $date->isToday();
                                $rentalCount = $dailyRentalCounts[$day] ?? 0;
                                $hasRentals = $rentalCount > 0;
                            @endphp

                            <div class="relative">
                                <div class="h-8 w-8 mx-auto flex items-center justify-center rounded-full text-sm
                                    @if($isToday) bg-gradient-to-br from-purple-500 to-pink-500 text-white font-semibold shadow-md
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

                <div class="space-y-3 text-sm mt-4">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-gradient-to-br from-purple-500 to-pink-500"></div>
                        <span class="text-slate-600">Hari ini</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-green-400"></div>
                        <span class="text-slate-600">Ada peminjaman aktif</span>
                    </div>
                    <div class="mt-3 p-3 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border border-purple-100">
                        <p class="text-sm font-medium text-purple-800">📌 Hari ini: {{ $activeRentalsToday ?? 0 }} peminjaman aktif</p>
                        <p class="text-xs text-purple-600 mt-1">Besok: {{ $rentalsTomorrow ?? 0 }} akan dimulai</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATUS PEMINJAMAN --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            @php
                $statusCards = [
                    ['label'=>'Menunggu Approval', 'value'=>$pendingRentals ?? 0, 'icon'=>'⏳', 'color'=>'purple', 'status'=>'pending'],
                    ['label'=>'Sedang Dipinjam',   'value'=>$activeRentals ?? 0,  'icon'=>'📌', 'color'=>'pink',   'status'=>'active'],
                    ['label'=>'Terlambat',         'value'=>$overdueRentals ?? 0, 'icon'=>'⚠️', 'color'=>'rose',   'status'=>'late'],
                    ['label'=>'Selesai',           'value'=>$completedRentals ?? 0,'icon'=>'✅', 'color'=>'violet', 'status'=>'returned'],
                ];
                $colorMap = [
                    'purple' => 'border-purple-200 bg-purple-50/60 text-purple-700',
                    'pink'   => 'border-pink-200 bg-pink-50/60 text-pink-700',
                    'rose'   => 'border-rose-200 bg-rose-50/60 text-rose-700',
                    'violet' => 'border-violet-200 bg-violet-50/60 text-violet-700',
                ];
            @endphp
            @foreach($statusCards as $s)
            <a href="{{ route('rentals.index', ['status' => $s['status']]) }}"
               class="glass-card border {{ $colorMap[$s['color']] }} p-5 rounded-2xl hover:shadow-md hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium opacity-70">{{ $s['label'] }}</p>
                        <p class="text-3xl font-bold mt-1">{{ $s['value'] }}</p>
                    </div>
                    <span class="text-3xl">{{ $s['icon'] }}</span>
                </div>
            </a>
            @endforeach
        </div>

        {{-- STATISTIK FOTO --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="glass-card p-5 rounded-2xl border-l-4 border-red-400">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-red-100 rounded-xl">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Foto Sebelum</p>
                        <p class="text-2xl font-bold text-slate-800">{{ $beforePhotos ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-5 rounded-2xl border-l-4 border-green-400">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-green-100 rounded-xl">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Foto Sesudah</p>
                        <p class="text-2xl font-bold text-slate-800">{{ $afterPhotos ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-5 rounded-2xl border-l-4 border-blue-400">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-blue-100 rounded-xl">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Total Foto</p>
                        <p class="text-2xl font-bold text-slate-800">{{ $allPhotos ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- PENDING APPROVAL & WAITING RETURN --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            {{-- PENDING APPROVAL --}}
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-pink-50 border-b border-purple-100 flex justify-between items-center">
                    <h3 class="text-base font-semibold text-slate-800">⏳ Menunggu Approval</h3>
                    <a href="{{ route('rentals.index', ['status' => 'pending']) }}" class="text-xs text-purple-600 hover:underline">Lihat Semua →</a>
                </div>
                @if(isset($pendingApprovals) && $pendingApprovals->count())
                    <div class="divide-y divide-slate-100">
                        @foreach($pendingApprovals as $r)
                        <div class="px-6 py-3 hover:bg-purple-50/40 transition flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-purple-400 to-pink-400 flex items-center justify-center text-white text-sm font-bold">
                                    {{ strtoupper(substr($r->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-800">{{ $r->user->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-slate-500">{{ $r->tool->name ?? 'N/A' }} · {{ $r->quantity }}x</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-slate-400">{{ $r->created_at->diffForHumans() }}</span>
                                <form action="{{ route('rentals.approve', $r) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button onclick="return confirm('Setujui peminjaman ini?')"
                                            class="px-3 py-1 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-xs rounded-full hover:opacity-90 transition">
                                        Setujui
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="p-8 text-center text-slate-400 text-sm">Tidak ada peminjaman pending ✨</p>
                @endif
            </div>

            {{-- WAITING RETURN --}}
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-fuchsia-50 to-violet-50 border-b border-fuchsia-100 flex justify-between items-center">
                    <h3 class="text-base font-semibold text-slate-800">🔄 Menunggu Konfirmasi Kembali</h3>
                    <a href="{{ route('rentals.index', ['status' => 'waiting_return_approval']) }}" class="text-xs text-fuchsia-600 hover:underline">Lihat Semua →</a>
                </div>
                @if(isset($returnApprovals) && $returnApprovals->count())
                    <div class="divide-y divide-slate-100">
                        @foreach($returnApprovals as $r)
                        <div class="px-6 py-3 hover:bg-fuchsia-50/40 transition flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-fuchsia-400 to-violet-400 flex items-center justify-center text-white text-sm font-bold">
                                    {{ strtoupper(substr($r->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-800">{{ $r->user->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-slate-500">{{ $r->tool->name ?? 'N/A' }} · {{ $r->quantity }}x</p>
                                    <p class="text-xs {{ \Carbon\Carbon::parse($r->end_date)->isPast() ? 'text-red-500' : 'text-slate-400' }}">
                                        Jatuh tempo: {{ \Carbon\Carbon::parse($r->end_date)->format('d/m/Y') }}
                                        @if(\Carbon\Carbon::parse($r->end_date)->isPast())
                                            <span class="text-red-600 font-medium">(Terlambat!)</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <form action="{{ route('rentals.completeReturn', $r) }}" method="POST">
                                @csrf @method('PATCH')
                                <button onclick="return confirm('Konfirmasi pengembalian alat?')"
                                        class="px-3 py-1 bg-gradient-to-r from-fuchsia-500 to-violet-500 text-white text-xs rounded-full hover:opacity-90 transition">
                                    Konfirmasi
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="p-8 text-center text-slate-400 text-sm">Tidak ada pengembalian pending ✨</p>
                @endif
            </div>
        </div>

        {{-- PEMINJAMAN TERBARU --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-base font-semibold text-slate-800">📋 Peminjaman Terbaru</h3>
                    <a href="{{ route('rentals.index') }}" class="text-xs text-purple-600 hover:underline">Lihat Semua →</a>
                </div>
                @if(isset($recentRentals) && $recentRentals->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gradient-to-r from-purple-50 to-pink-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">User</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Alat</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($recentRentals as $r)
                                <tr class="hover:bg-purple-50/30 transition">
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-slate-700 text-xs">{{ $r->user->name ?? 'N/A' }}</p>
                                        <p class="text-xs text-slate-400">{{ $r->user->email ?? '' }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-xs text-slate-700">{{ $r->tool->name ?? 'N/A' }}</td>
                                    <td class="px-5 py-3">
                                        @php
                                            $badge = [
                                                'pending'  => 'bg-yellow-100 text-yellow-700',
                                                'approved' => 'bg-blue-100 text-blue-700',
                                                'active'   => 'bg-green-100 text-green-700',
                                                'late'     => 'bg-red-100 text-red-700',
                                                'returned' => 'bg-purple-100 text-purple-700',
                                                'waiting_return_approval' => 'bg-fuchsia-100 text-fuchsia-700',
                                            ][$r->status] ?? 'bg-slate-100 text-slate-600';
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-full text-xs {{ $badge }}">{{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                                    </td>
                                    <td class="px-5 py-3 text-xs text-slate-500">{{ $r->created_at->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="p-8 text-center text-slate-400 text-sm">Belum ada peminjaman</p>
                @endif
            </div>

            {{-- USER TERBARU --}}
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-base font-semibold text-slate-800">👥 User Terbaru</h3>
                    <a href="{{ route('users.index') }}" class="text-xs text-purple-600 hover:underline">Lihat Semua →</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentUsers ?? [] as $u)
                    <div class="px-6 py-3 flex items-center justify-between hover:bg-purple-50/30 transition">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-violet-400 to-pink-400 flex items-center justify-center text-white text-sm font-bold">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $u->name }}</p>
                                <p class="text-xs text-slate-500">{{ $u->email }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs px-2 py-0.5 rounded-full
                                {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-slate-100 text-slate-600' }}">
                                {{ ucfirst($u->role) }}
                            </span>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $u->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                        <p class="p-8 text-center text-slate-400 text-sm">Belum ada user</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="glass-card rounded-2xl p-6 mb-8">
            <h3 class="text-base font-semibold text-slate-800 mb-4">⚡ Aksi Cepat</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @php
                    $actions = [
                        ['label'=>'Tambah User',   'icon'=>'👤', 'route'=>'users.create',      'gradient'=>'from-violet-500 to-purple-600'],
                        ['label'=>'Tambah Alat',   'icon'=>'🔧', 'route'=>'tools.create',      'gradient'=>'from-purple-500 to-pink-500'],
                        ['label'=>'Kategori',      'icon'=>'📁', 'route'=>'categories.index',  'gradient'=>'from-pink-500 to-rose-500'],
                        ['label'=>'Peminjaman',    'icon'=>'📋', 'route'=>'rentals.index',     'gradient'=>'from-fuchsia-500 to-violet-500'],
                        ['label'=>'Kelola User',   'icon'=>'👥', 'route'=>'users.index',       'gradient'=>'from-indigo-500 to-purple-500'],
                        ['label'=>'Foto Alat',     'icon'=>'🖼️', 'route'=>'tool_photo.index',  'gradient'=>'from-rose-400 to-pink-500'],
                    ];
                @endphp
                @foreach($actions as $a)
                @if(Route::has($a['route']))
                <a href="{{ route($a['route']) }}"
                   class="group flex flex-col items-center justify-center p-4 rounded-xl bg-gradient-to-br {{ $a['gradient'] }} text-white text-center hover:shadow-lg hover:-translate-y-1 transition-all duration-200">
                    <span class="text-2xl mb-1 group-hover:scale-110 transition-transform">{{ $a['icon'] }}</span>
                    <span class="text-xs font-medium">{{ $a['label'] }}</span>
                </a>
                @endif
                @endforeach
            </div>
        </div>

        <div class="text-center text-xs text-slate-400">
            Terakhir diperbarui: {{ now()->format('d F Y H:i') }} WIB
        </div>
    </div>

    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 4px 20px rgba(147, 51, 234, 0.08), 0 1px 4px rgba(0,0,0,0.02);
        }
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 8px 30px rgba(147, 51, 234, 0.12), 0 2px 8px rgba(0,0,0,0.05);
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Monthly Chart
            const monthlyCtx = document.getElementById('monthlyRentalChart');
            if (monthlyCtx) {
                new Chart(monthlyCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($months ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) !!},
                        datasets: [{
                            label: 'Jumlah Peminjaman',
                            data: {!! json_encode($monthlyRentals ?? [0,0,0,0,0,0]) !!},
                            borderColor: '#9333ea',
                            backgroundColor: function(context) {
                                const chart = context.chart;
                                const {ctx, chartArea} = chart;
                                if (!chartArea) return 'rgba(147,51,234,0.1)';
                                const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                                gradient.addColorStop(0, 'rgba(147,51,234,0.3)');
                                gradient.addColorStop(0.5, 'rgba(236,72,153,0.15)');
                                gradient.addColorStop(1, 'rgba(255,255,255,0)');
                                return gradient;
                            },
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#9333ea',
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
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(88,28,135,0.9)',
                                padding: 10,
                                cornerRadius: 8,
                                titleFont: { size: 12, weight: 'bold' },
                                bodyFont: { size: 11 }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, color: '#94a3b8', font: { size: 10 } },
                                grid: { color: 'rgba(147,51,234,0.05)' },
                                border: { dash: [4,4] }
                            },
                            x: {
                                ticks: { color: '#94a3b8', font: { size: 10 } },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
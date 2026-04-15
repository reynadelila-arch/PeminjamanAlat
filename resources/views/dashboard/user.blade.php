<x-app-layout>
    <div class="py-12">
        <div class="px-6">
            
            <!-- NOTIFIKASI SUKSES/ERROR -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <!-- STATISTIK USER -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                @php
                    $userStats = [
                        ['label'=>'Total Peminjaman', 'value'=>$userRentals, 'icon'=>'📋', 'gradient'=>'from-blue-500 to-blue-600', 'route'=>'rentals.index', 'params'=>[]],
                        ['label'=>'Peminjaman Aktif', 'value'=>$activeRentals, 'icon'=>'📌', 'gradient'=>'from-green-500 to-emerald-600', 'route'=>'rentals.index', 'params'=>['status'=>'active']],
                        ['label'=>'Menunggu Approval', 'value'=>$pendingRentals, 'icon'=>'⏳', 'gradient'=>'from-yellow-500 to-amber-600', 'route'=>'rentals.index', 'params'=>['status'=>'pending']],
                        ['label'=>'Terlambat', 'value'=>$overdueRentals, 'icon'=>'⚠️', 'gradient'=>'from-red-500 to-rose-600', 'route'=>'rentals.index', 'params'=>['status'=>'late']],
                    ];
                @endphp
                
                @foreach($userStats as $stat)
                <a href="{{ route($stat['route'], $stat['params']) }}" 
                   class="stat-card group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br {{ $stat['gradient'] }} text-white shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute -top-4 -right-4 text-6xl opacity-20 group-hover:opacity-30 transition-opacity">{{ $stat['icon'] }}</div>
                    <p class="text-xs font-medium text-white/80 uppercase tracking-wider">{{ $stat['label'] }}</p>
                    <p class="text-3xl font-bold mt-1">{{ $stat['value'] }}</p>
                    <p class="text-xs text-white/60 mt-1">Lihat detail →</p>
                </a>
                @endforeach
            </div>

            <!-- REQUEST ADMIN BUTTON - UNTUK USER BIASA -->
            @if(Auth::user()->role === 'user')
            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-2xl p-6 shadow-lg border border-purple-100 mb-8">
                <div class="flex items-start justify-between">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl">👑</div>
                        <div>
                            <h3 class="text-xl font-bold text-purple-800 mb-2">Ingin Menjadi Admin?</h3>
                            <p class="text-purple-600 text-sm mb-4">Dengan menjadi admin, Anda dapat mengelola alat dan menyetujui peminjaman.</p>
                            
                            <!-- Tombol untuk membuka modal -->
                            <button onclick="openRequestModal()" 
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2 rounded-lg transition shadow-md hover:shadow-lg">
                                Ajukan Request Menjadi Admin
                            </button>
                        </div>
                    </div>
                    
                    <!-- Cek apakah user sudah pernah request -->
                    @php
                        $existingRequest = App\Models\AdminRequest::where('user_id', Auth::id())->latest()->first();
                    @endphp
                    
                    @if($existingRequest)
                        <div class="bg-white rounded-lg p-3 shadow-sm">
                            @if($existingRequest->status === 'pending')
                                <span class="inline-flex items-center gap-2 text-yellow-600">
                                    <span class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></span>
                                    Status: Menunggu persetujuan Super Admin
                                </span>
                            @elseif($existingRequest->status === 'approved')
                                <span class="inline-flex items-center gap-2 text-green-600">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    Status: ✅ Disetujui! Anda sekarang admin
                                </span>
                            @elseif($existingRequest->status === 'rejected')
                                <span class="inline-flex items-center gap-2 text-red-600">
                                    <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                                    Status: ❌ Ditolak - Anda bisa mengajukan ulang
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- MODAL REQUEST ADMIN -->
            <div id="requestModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
                <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 shadow-2xl">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-purple-800">Ajukan Request Admin</h3>
                        <button onclick="closeRequestModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                    </div>
                    
                    <form action="{{ route('admin-requests.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Alasan ingin menjadi admin</label>
                            <textarea name="reason" rows="4" 
                                      class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500"
                                      placeholder="Contoh: Saya ingin membantu mengelola alat dan menyetujui peminjaman..."></textarea>
                            <p class="text-xs text-gray-500 mt-1">Opsional, tapi sangat disarankan</p>
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="button" onclick="closeRequestModal()" 
                                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 rounded-lg transition">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 rounded-lg transition">
                                Kirim Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                function openRequestModal() {
                    document.getElementById('requestModal').classList.remove('hidden');
                    document.getElementById('requestModal').classList.add('flex');
                }
                
                function closeRequestModal() {
                    document.getElementById('requestModal').classList.add('hidden');
                    document.getElementById('requestModal').classList.remove('flex');
                }
                
                // Tutup modal jika klik di luar
                window.onclick = function(event) {
                    const modal = document.getElementById('requestModal');
                    if (event.target === modal) {
                        closeRequestModal();
                    }
                }
            </script>
            @endif

            <!-- KALENDER & DIAGRAM -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- KALENDER -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-slate-800">📅 Kalender Peminjaman</h3>
                        <span class="text-sm bg-purple-100 text-purple-600 px-3 py-1 rounded-full">{{ now()->format('F Y') }}</span>
                    </div>
                    
                    <div class="mb-4">
                        <div class="grid grid-cols-7 gap-1 mb-2 text-center">
                            @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $day)
                            <div class="text-sm font-medium text-slate-500 py-1">{{ $day }}</div>
                            @endforeach
                        </div>
                        
                        <div class="grid grid-cols-7 gap-1 text-center">
                            @php
                                $today = now();
                                $firstDay = $today->copy()->startOfMonth();
                                $lastDay = $today->copy()->endOfMonth();
                                $startDay = $firstDay->copy()->startOfWeek();
                                $endDay = $lastDay->copy()->endOfWeek();
                                
                                // Ambil tanggal peminjaman user
                                $rentalDates = App\Models\Rental::where('user_id', Auth::id())
                                    ->where('approval_status', 'approved')
                                    ->get()
                                    ->flatMap(function($rental) {
                                        $dates = [];
                                        $current = $rental->start_date->copy();
                                        while ($current <= $rental->end_date) {
                                            $dates[] = $current->format('Y-m-d');
                                            $current->addDay();
                                        }
                                        return $dates;
                                    })
                                    ->toArray();
                            @endphp
                            
                            @for($date = $startDay; $date <= $endDay; $date->addDay())
                                @php
                                    $isCurrentMonth = $date->month == $today->month;
                                    $isToday = $date->format('Y-m-d') == $today->format('Y-m-d');
                                    $hasRental = in_array($date->format('Y-m-d'), $rentalDates);
                                @endphp
                                
                                <div class="relative py-1">
                                    <div class="h-8 w-8 mx-auto flex items-center justify-center rounded-full text-sm
                                        @if($isToday) bg-purple-500 text-white font-semibold
                                        @elseif($hasRental && $isCurrentMonth) bg-green-100 text-green-700 font-medium
                                        @elseif(!$isCurrentMonth) text-slate-300
                                        @else text-slate-700 @endif">
                                        {{ $date->format('j') }}
                                    </div>
                                    @if($hasRental && !$isToday && $isCurrentMonth)
                                        <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-green-500 rounded-full"></div>
                                    @endif
                                </div>
                            @endfor
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-center gap-6 mt-4 text-sm">
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full bg-purple-500"></div>
                            <span class="text-slate-600">Hari ini</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full bg-green-200 border-2 border-green-500"></div>
                            <span class="text-slate-600">Ada peminjaman</span>
                        </div>
                    </div>
                </div>

                <!-- DIAGRAM STATUS -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">📊 Status Peminjaman</h3>
                    
                    <div class="space-y-4 mb-6">
                        @php
                            $totalStats = max($userRentals, 1);
                            $statusData = [
                                ['label'=>'Aktif', 'value'=>$activeRentals, 'color'=>'green', 'percent'=>($activeRentals/$totalStats)*100],
                                ['label'=>'Selesai', 'value'=>$completedRentals, 'color'=>'blue', 'percent'=>($completedRentals/$totalStats)*100],
                                ['label'=>'Menunggu', 'value'=>$pendingRentals, 'color'=>'yellow', 'percent'=>($pendingRentals/$totalStats)*100],
                                ['label'=>'Terlambat', 'value'=>$overdueRentals, 'color'=>'red', 'percent'=>($overdueRentals/$totalStats)*100],
                            ];
                            $colorMap = [
                                'green' => 'bg-green-500',
                                'blue' => 'bg-blue-500',
                                'yellow' => 'bg-yellow-500',
                                'red' => 'bg-red-500',
                            ];
                        @endphp
                        
                        @foreach($statusData as $data)
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-slate-600">{{ $data['label'] }}</span>
                                <span class="font-semibold text-slate-800">{{ $data['value'] }}</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                <div class="{{ $colorMap[$data['color']] }} h-2.5 rounded-full" 
                                     style="width: {{ $data['percent'] }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="flex flex-col items-center justify-center mt-4">
                        <div class="relative w-48 h-48">
                            <svg viewBox="0 0 100 100" class="w-48 h-48 transform -rotate-90">
                                @php
                                    $total = max($userRentals, 1);
                                    $angles = [
                                        $activeRentals,
                                        $completedRentals,
                                        $pendingRentals,
                                        $overdueRentals
                                    ];
                                    
                                    $colors = ['#10b981', '#3b82f6', '#eab308', '#ef4444'];
                                    $startAngle = 0;
                                    
                                    foreach($angles as $index => $value) {
                                        if($value > 0) {
                                            $percentage = $value / $total;
                                            $angle = $percentage * 360;
                                            $endAngle = $startAngle + $angle;
                                            
                                            $x1 = 50 + 40 * cos(deg2rad($startAngle));
                                            $y1 = 50 + 40 * sin(deg2rad($startAngle));
                                            $x2 = 50 + 40 * cos(deg2rad($endAngle));
                                            $y2 = 50 + 40 * sin(deg2rad($endAngle));
                                            
                                            $largeArc = $angle > 180 ? 1 : 0;
                                            
                                            $path = "M 50 50 L $x1 $y1 A 40 40 0 $largeArc 1 $x2 $y2 Z";
                                            echo "<path d='$path' fill='{$colors[$index]}' />";
                                            
                                            $startAngle = $endAngle;
                                        }
                                    }
                                @endphp
                                <circle cx="50" cy="50" r="25" fill="white" />
                            </svg>
                            
                            <div class="absolute inset-0 flex items-center justify-center flex-col">
                                <span class="text-3xl font-bold text-slate-800">{{ $userRentals }}</span>
                                <span class="text-xs text-slate-500">Total</span>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mt-6 w-full">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-green-500"></span>
                                <span class="text-sm text-slate-600">Aktif ({{ $activeRentals }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                                <span class="text-sm text-slate-600">Selesai ({{ $completedRentals }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                                <span class="text-sm text-slate-600">Menunggu ({{ $pendingRentals }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-red-500"></span>
                                <span class="text-sm text-slate-600">Terlambat ({{ $overdueRentals }})</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PEMINJAMAN AKTIF -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-slate-100 mb-8">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-slate-800">📌 Peminjaman Aktif Anda</h3>
                    <a href="{{ route('rentals.index', ['status' => 'active']) }}" class="text-sm text-purple-600 hover:underline">
                        Lihat semua →
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    @if($currentRentals->count() > 0)
                        <table class="min-w-full text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Alat</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($currentRentals as $rental)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-slate-800">{{ $rental->tool->name }}</p>
                                        <p class="text-xs text-slate-500">Jumlah: {{ $rental->quantity }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-700">{{ $rental->start_date->format('d/m/Y') }}</p>
                                        <p class="text-xs text-slate-500">s/d {{ $rental->end_date->format('d/m/Y') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            if($rental->status === 'late') {
                                                $badgeClass = 'bg-red-100 text-red-700';
                                                $badgeText = 'Terlambat';
                                            } elseif($rental->status === 'waiting_return_approval') {
                                                $badgeClass = 'bg-purple-100 text-purple-700';
                                                $badgeText = 'Menunggu Konfirmasi';
                                            } elseif($rental->end_date->diffInDays(now()) <= 2) {
                                                $badgeClass = 'bg-yellow-100 text-yellow-700';
                                                $badgeText = 'Hampir Jatuh Tempo';
                                            } else {
                                                $badgeClass = 'bg-green-100 text-green-700';
                                                $badgeText = 'Aktif';
                                            }
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                                            {{ $badgeText }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($rental->status === 'active' || $rental->status === 'late')
                                            <a href="{{ route('rentals.return', $rental) }}" 
                                               class="inline-flex items-center px-3 py-1.5 bg-blue-500 text-white text-xs font-medium rounded-full hover:bg-blue-600 transition">
                                                Kembalikan
                                            </a>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-10 text-center">
                            <div class="text-6xl mb-3">📭</div>
                            <p class="text-slate-400">Tidak ada peminjaman aktif</p>
                            <a href="{{ route('rentals.create') }}" class="inline-block mt-3 text-sm text-purple-600 hover:underline">
                                Ajukan peminjaman sekarang →
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ALAT TERSEDIA & PENGEMBALIAN MENDEKAT -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-slate-100">
                    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-slate-800">🔧 Alat Tersedia</h3>
                        <a href="{{ route('tools.index') }}" class="text-sm text-green-600 hover:underline">
                            Lihat semua →
                        </a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        @if($availableTools->count() > 0)
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Alat</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Stok</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Harga</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($availableTools as $tool)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-slate-800">{{ $tool->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $tool->category->name ?? '-' }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            @php
                                                $stockClass = $tool->stock_available > 5 ? 'bg-green-100 text-green-700' : ($tool->stock_available > 2 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700');
                                            @endphp
                                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $stockClass }}">
                                                {{ $tool->stock_available }} tersedia
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-700">
                                            @if($tool->rental_price > 0)
                                                Rp {{ number_format($tool->rental_price, 0, ',', '.') }}/hari
                                            @else
                                                <span class="text-green-600 font-medium">Gratis</span>
                                            @endif
                                         </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('rentals.create') }}?tool_id={{ $tool->id }}" 
                                               class="inline-flex items-center px-3 py-1.5 bg-blue-500 text-white text-xs font-medium rounded-full hover:bg-blue-600 transition">
                                                Pinjam
                                            </a>
                                         </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-10 text-center">
                                <div class="text-6xl mb-3">🔧</div>
                                <p class="text-slate-400">Tidak ada alat tersedia</p>
                            </div>
                        @endif
                    </div>
                </div>

                @if($upcomingReturns->count() > 0)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-slate-100">
                    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-slate-800">⏰ Pengembalian Mendatang</h3>
                        <span class="text-sm bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full">
                            {{ $upcomingReturns->count() }} alat
                        </span>
                    </div>
                    
                    <div class="p-6 space-y-3">
                        @foreach($upcomingReturns as $rental)
                        <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-xl border border-yellow-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 text-xl">
                                    ⏰
                                </div>
                                <div>
                                    <p class="font-medium text-slate-800">{{ $rental->tool->name }}</p>
                                    <p class="text-xs text-slate-500">Jatuh tempo: {{ $rental->end_date->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-medium text-amber-600">
                                    {{ $rental->end_date->diffForHumans() }}
                                </span>
                                @if($rental->status === 'active' || $rental->status === 'late')
                                    <div class="mt-1">
                                        <a href="{{ route('rentals.return', $rental) }}" 
                                           class="text-xs text-blue-600 hover:underline">
                                            Kembalikan →
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- RIWAYAT TERBARU -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-slate-100 mb-8">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-slate-800">📋 Riwayat Terbaru</h3>
                    <a href="{{ route('rentals.index') }}" class="text-sm text-purple-600 hover:underline">
                        Lihat semua →
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    @if($recentHistory->count() > 0)
                        <table class="min-w-full text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Alat</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Detail</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($recentHistory as $rental)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-slate-800">{{ $rental->tool->name }}</p>
                                     </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-700">{{ $rental->created_at->format('d/m/Y') }}</p>
                                        <p class="text-xs text-slate-500">
                                            {{ $rental->start_date->format('d/m') }} - {{ $rental->end_date->format('d/m/Y') }}
                                        </p>
                                     </td>
                                    <td class="px-6 py-4">
                                        @php
                                            if($rental->status === 'waiting_return_approval') {
                                                $badgeClass = 'bg-purple-100 text-purple-700';
                                                $badgeText = 'Menunggu Konfirmasi';
                                            } elseif($rental->status === 'returned') {
                                                $badgeClass = 'bg-green-100 text-green-700';
                                                $badgeText = 'Selesai';
                                            } elseif($rental->status === 'late') {
                                                $badgeClass = 'bg-red-100 text-red-700';
                                                $badgeText = 'Terlambat';
                                            } elseif($rental->approval_status === 'pending') {
                                                $badgeClass = 'bg-yellow-100 text-yellow-700';
                                                $badgeText = 'Menunggu';
                                            } elseif($rental->approval_status === 'approved') {
                                                $badgeClass = 'bg-blue-100 text-blue-700';
                                                $badgeText = 'Aktif';
                                            } else {
                                                $badgeClass = 'bg-slate-100 text-slate-600';
                                                $badgeText = 'Ditolak';
                                            }
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                                            {{ $badgeText }}
                                        </span>
                                     </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('rentals.show', $rental) }}" 
                                           class="text-sm text-purple-600 hover:underline">
                                            Lihat →
                                        </a>
                                     </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-10 text-center">
                            <div class="text-6xl mb-3">📭</div>
                            <p class="text-slate-400">Belum ada riwayat peminjaman</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('rentals.create') }}" 
                   class="block p-6 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl text-white hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <span class="text-4xl mb-2 block">📝</span>
                    <h4 class="text-lg font-semibold">Ajukan Peminjaman</h4>
                    <p class="text-sm text-white/80 mt-1">Pinjam alat baru</p>
                </a>
                
                <a href="{{ route('rentals.index') }}" 
                   class="block p-6 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl text-white hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <span class="text-4xl mb-2 block">📋</span>
                    <h4 class="text-lg font-semibold">Lihat Riwayat</h4>
                    <p class="text-sm text-white/80 mt-1">Cek status peminjaman</p>
                </a>
                
                <a href="{{ route('tools.index') }}" 
                   class="block p-6 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl text-white hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <span class="text-4xl mb-2 block">🔧</span>
                    <h4 class="text-lg font-semibold">Browse Alat</h4>
                    <p class="text-sm text-white/80 mt-1">Lihat alat tersedia</p>
                </a>
            </div>

            <div class="text-center text-sm text-slate-400 mt-8">
                Terakhir diperbarui: {{ now()->format('d F Y H:i') }} WIB
            </div>
        </div>
    </div>
</x-app-layout>
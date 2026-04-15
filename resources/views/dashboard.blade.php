<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ Auth::user()->isAdmin() ? 'Dashboard Admin' : 'Dashboard User' }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    Selamat datang, {{ Auth::user()->name }}
                    ({{ ucfirst(Auth::user()->role) }})
                </p>
            </div>
            @if(Auth::user()->isAdmin() && $returnApprovals->count() > 0)
            <div class="relative">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                    ⏳ {{ $returnApprovals->count() }} Pengembalian Menunggu
                </span>
            </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- BAGIAN PERSETUJUAN PENGEMBALIAN UNTUK ADMIN -->
            @if(Auth::user()->isAdmin() && $returnApprovals->count() > 0)
            <div class="bg-white shadow-lg rounded-lg mb-8 border-l-4 border-purple-500">
                <div class="px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                📋 Persetujuan Pengembalian
                            </h3>
                            <p class="text-sm text-gray-600 mt-1">
                                {{ $returnApprovals->count() }} permintaan menunggu persetujuan
                            </p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">
                                {{ $returnApprovals->where('status', 'waiting_return_approval')->count() }} Menunggu
                            </span>
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                {{ $returnApprovals->where('status', 'late')->count() }} Terlambat
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Peminjaman</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($returnApprovals as $rental)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $rental->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $rental->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $rental->tool->name }}</div>
                                    <div class="text-xs text-gray-500">Jumlah: {{ $rental->quantity }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div>{{ $rental->start_date->format('d/m/Y') }}</div>
                                    <div>s/d {{ $rental->end_date->format('d/m/Y') }}</div>
                                    @if($rental->return_date)
                                    <div class="text-xs text-blue-600">
                                        Dikembalikan: {{ $rental->return_date->format('d/m/Y H:i') }}
                                    </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($rental->status === 'waiting_return_approval')
                                        <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">
                                            Menunggu Konfirmasi
                                        </span>
                                        <div class="text-xs text-gray-500 mt-1">
                                            User sudah klik "Kembalikan"
                                        </div>
                                    @elseif($rental->status === 'late')
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                            Terlambat
                                        </span>
                                        <div class="text-xs text-red-500 mt-1">
                                            Telat: {{ $rental->end_date->diffInDays(now()) }} hari
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <form action="{{ route('rentals.approveReturn', $rental) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                                ✅ Setujui
                                            </button>
                                        </form>
                                        <a href="{{ route('rentals.show', $rental) }}" 
                                           class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            👁 Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Statistik User -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Peminjaman -->
                <div class="bg-white overflow-hidden shadow-lg rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-lg bg-blue-500 p-3">
                                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5">
                                <p class="text-sm font-medium text-gray-500">Total Peminjaman</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $userRentals }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('rentals.index') }}" class="text-sm text-blue-600 hover:text-blue-800 flex items-center">
                                Lihat riwayat
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Peminjaman Aktif -->
                <div class="bg-white overflow-hidden shadow-lg rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-lg bg-green-500 p-3">
                                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5">
                                <p class="text-sm font-medium text-gray-500">Peminjaman Aktif</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $activeRentals }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('rentals.index') }}?status=active" class="text-sm text-green-600 hover:text-green-800 flex items-center">
                                Lihat detail
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Menunggu Approval -->
                <div class="bg-white overflow-hidden shadow-lg rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-lg bg-yellow-500 p-3">
                                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5">
                                <p class="text-sm font-medium text-gray-500">Menunggu Approval</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $pendingRentals }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Dalam proses review
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Terlambat -->
                <div class="bg-white overflow-hidden shadow-lg rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-lg bg-red-500 p-3">
                                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5">
                                <p class="text-sm font-medium text-gray-500">Keterlambatan</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $overdueRentals }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            @if($overdueRentals > 0)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Butuh perhatian
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Tepat waktu
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Diagram dan Calendar -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Pie Chart Status Peminjaman -->
                <div class="lg:col-span-2 bg-white shadow-lg rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Statistik Peminjaman Anda</h3>
                        <div class="flex space-x-2">
                            <button onclick="toggleChart('pie')" class="px-3 py-1 text-xs rounded-lg bg-blue-100 text-blue-800">
                                Pie Chart
                            </button>
                            <button onclick="toggleChart('bar')" class="px-3 py-1 text-xs rounded-lg bg-gray-100 text-gray-800">
                                Bar Chart
                            </button>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Pie Chart Container -->
                        <div class="h-64">
                            <canvas id="pieChart"></canvas>
                        </div>
                        
                        <!-- Bar Chart Container (hidden by default) -->
                        <div class="h-64 hidden" id="barChartContainer">
                            <canvas id="barChart"></canvas>
                        </div>
                        
                        <!-- Legend -->
                        <div class="flex flex-col justify-center">
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full bg-blue-500 mr-2"></div>
                                    <span class="text-sm text-gray-700">Peminjaman Aktif</span>
                                    <span class="ml-auto text-sm font-medium text-gray-900">{{ $activeRentals }}</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full bg-yellow-500 mr-2"></div>
                                    <span class="text-sm text-gray-700">Menunggu Approval</span>
                                    <span class="ml-auto text-sm font-medium text-gray-900">{{ $pendingRentals }}</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                                    <span class="text-sm text-gray-700">Selesai</span>
                                    <span class="ml-auto text-sm font-medium text-gray-900">{{ $completedRentals ?? 0 }}</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full bg-red-500 mr-2"></div>
                                    <span class="text-sm text-gray-700">Ditolak/Terlambat</span>
                                    <span class="ml-auto text-sm font-medium text-gray-900">{{ $overdueRentals }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mini Calendar -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Kalender Peminjaman</h3>
                        <div class="flex space-x-2">
                            <button onclick="prevMonth()" class="p-1 rounded hover:bg-gray-100">
                                <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button onclick="nextMonth()" class="p-1 rounded hover:bg-gray-100">
                                <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Calendar Header -->
                    <div class="grid grid-cols-7 gap-1 mb-2">
                        <div class="text-center text-xs font-medium text-gray-500">Min</div>
                        <div class="text-center text-xs font-medium text-gray-500">Sen</div>
                        <div class="text-center text-xs font-medium text-gray-500">Sel</div>
                        <div class="text-center text-xs font-medium text-gray-500">Rab</div>
                        <div class="text-center text-xs font-medium text-gray-500">Kam</div>
                        <div class="text-center text-xs font-medium text-gray-500">Jum</div>
                        <div class="text-center text-xs font-medium text-gray-500">Sab</div>
                    </div>
                    
                    <!-- Calendar Days -->
                    <div id="calendar" class="grid grid-cols-7 gap-1">
                        <!-- Calendar akan diisi oleh JavaScript -->
                    </div>
                    
                    <!-- Legend -->
                    <div class="mt-4 pt-4 border-t">
                        <div class="flex items-center space-x-4 text-xs">
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full bg-blue-500 mr-1"></div>
                                <span class="text-gray-600">Mulai</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full bg-green-500 mr-1"></div>
                                <span class="text-gray-600">Selesai</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full bg-red-500 mr-1"></div>
                                <span class="text-gray-600">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Peminjaman Aktif dan Alat Tersedia -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Peminjaman Aktif -->
                <div class="bg-white shadow-lg rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800">Peminjaman Aktif Anda</h3>
                            <a href="{{ route('rentals.index') }}?status=active" class="text-sm text-blue-600 hover:text-blue-800">
                                Lihat semua
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        @if($currentRentals->count() > 0)
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alat</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($currentRentals as $rental)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $rental->tool->name }}</div>
                                            <div class="text-xs text-gray-500">Jumlah: {{ $rental->quantity }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $rental->start_date->format('d/m/Y') }}</div>
                                            <div class="text-xs text-gray-500">s/d {{ $rental->end_date->format('d/m/Y') }}</div>
                                            @if($rental->status === 'late')
                                                <div class="text-xs text-red-600 mt-1">
                                                    ⚠ Telat {{ $rental->end_date->diffInDays(now()) }} hari
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($rental->status === 'late')
                                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Terlambat</span>
                                            @elseif($rental->status === 'waiting_return_approval')
                                                <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">
                                                    Menunggu Konfirmasi
                                                </span>
                                            @elseif($rental->end_date->diffInDays(now()) <= 2)
                                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Hampir Jatuh Tempo</span>
                                            @elseif($rental->status === 'returned')
                                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Selesai</span>
                                            @else
                                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aktif</span>
                                            @endif
                                            
                                            @if($rental->status === 'waiting_return_approval')
                                                <div class="text-xs text-gray-500 mt-1">
                                                    Menunggu admin ACC pengembalian
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($rental->status === 'active' || $rental->status === 'late')
                                                <a href="{{ route('rentals.return', $rental) }}" 
                                                   class="text-sm text-blue-600 hover:text-blue-800">
                                                    Kembalikan
                                                </a>
                                            @elseif($rental->status === 'waiting_return_approval')
                                                <span class="text-xs text-gray-400">Menunggu admin</span>
                                            @elseif($rental->status === 'returned')
                                                <span class="text-xs text-gray-400">Selesai</span>
                                            @else
                                                <span class="text-xs text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-6 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="mt-2 text-gray-500">Tidak ada peminjaman aktif</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Alat Tersedia -->
                <div class="bg-white shadow-lg rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800">Alat Tersedia</h3>
                            <a href="{{ route('tools.index') }}" class="text-sm text-green-600 hover:text-green-800">
                                Lihat semua
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        @if($availableTools->count() > 0)
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alat</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Sewa</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($availableTools as $tool)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $tool->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $tool->category->name ?? '-' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $tool->stock_available > 5 ? 'bg-green-100 text-green-800' : ($tool->stock_available > 2 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                {{ $tool->stock_available }} tersedia
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                @if($tool->rental_price > 0)
                                                    Rp {{ number_format($tool->rental_price, 0, ',', '.') }}/hari
                                                @else
                                                    <span class="text-green-600">Gratis</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('rentals.create') }}?tool_id={{ $tool->id }}" 
                                               class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-lg bg-blue-100 text-blue-800 hover:bg-blue-200 transition duration-150">
                                                Pinjam
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-6 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <p class="mt-2 text-gray-500">Tidak ada alat tersedia saat ini</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Pengembalian Mendatang dan Riwayat -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Pengembalian Mendatang -->
                @if($upcomingReturns->count() > 0)
                <div class="bg-white shadow-lg rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800">Pengembalian Mendatang (3 Hari)</h3>
                            <span class="text-sm text-yellow-600">
                                {{ $upcomingReturns->count() }} alat
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($upcomingReturns as $rental)
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border border-yellow-100">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center mr-3">
                                        <svg class="h-5 w-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $rental->tool->name }}</p>
                                        <p class="text-xs text-gray-500">Jatuh tempo: {{ $rental->end_date->format('d/m/Y') }}</p>
                                        @if($rental->status === 'late')
                                            <span class="text-xs text-red-600">Status: Terlambat</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-medium text-yellow-600">
                                        {{ $rental->end_date->diffForHumans() }}
                                    </span>
                                    <div class="mt-1">
                                        @if($rental->status === 'active' || $rental->status === 'late')
                                            <a href="{{ route('rentals.return', $rental) }}" 
                                               class="text-xs text-blue-600 hover:text-blue-800">
                                                Kembalikan
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">
                                                {{ $rental->status === 'waiting_return_approval' ? 'Menunggu admin' : 'Selesai' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Riwayat Terbaru -->
                <div class="bg-white shadow-lg rounded-lg {{ $upcomingReturns->count() > 0 ? '' : 'lg:col-span-2' }}">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800">Riwayat Terbaru</h3>
                            <a href="{{ route('rentals.index') }}" class="text-sm text-gray-600 hover:text-gray-800">
                                Lihat semua
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        @if($recentHistory->count() > 0)
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alat</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($recentHistory as $rental)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $rental->tool->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $rental->created_at->format('d/m/Y') }}</div>
                                            <div class="text-xs text-gray-500">
                                                {{ $rental->start_date->format('d/m') }} - {{ $rental->end_date->format('d/m/Y') }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($rental->status === 'waiting_return_approval')
                                                <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">
                                                    Menunggu Konfirmasi
                                                </span>
                                            @elseif($rental->status === 'returned')
                                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                                    Selesai
                                                </span>
                                            @elseif($rental->status === 'late')
                                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                                    Terlambat
                                                </span>
                                            @elseif($rental->approval_status === 'pending')
                                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                                    Menunggu
                                                </span>
                                            @elseif($rental->approval_status === 'approved')
                                                @if($rental->status === 'returned')
                                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Selesai</span>
                                                @else
                                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Aktif</span>
                                                @endif
                                            @else
                                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Ditolak</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('rentals.show', $rental) }}" 
                                               class="text-sm text-blue-600 hover:text-blue-800">
                                                Lihat
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-6 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <p class="mt-2 text-gray-500">Belum ada riwayat peminjaman</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('rentals.create') }}" 
                   class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white p-6 rounded-lg shadow-lg flex flex-col items-center justify-center transition-all duration-300 hover:shadow-xl">
                    <svg class="h-10 w-10 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span class="text-lg font-semibold">Ajukan Peminjaman</span>
                    <p class="mt-2 text-sm opacity-90 text-center">Pinjam alat laboratorium baru</p>
                </a>
                
                <a href="{{ route('rentals.index') }}" 
                   class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-6 rounded-lg shadow-lg flex flex-col items-center justify-center transition-all duration-300 hover:shadow-xl">
                    <svg class="h-10 w-10 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span class="text-lg font-semibold">Lihat Riwayat</span>
                    <p class="mt-2 text-sm opacity-90 text-center">Cek status peminjaman Anda</p>
                </a>
                
                <a href="{{ route('tools.index') }}" 
                   class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white p-6 rounded-lg shadow-lg flex flex-col items-center justify-center transition-all duration-300 hover:shadow-xl">
                    <svg class="h-10 w-10 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="text-lg font-semibold">Browse Alat</span>
                    <p class="mt-2 text-sm opacity-90 text-center">Lihat alat yang tersedia</p>
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data untuk chart
        const chartData = {
            active: {{ $activeRentals }},
            pending: {{ $pendingRentals }},
            completed: {{ $completedRentals ?? 0 }},
            overdue: {{ $overdueRentals }}
        };

        // Inisialisasi Pie Chart
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        const pieChart = new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: ['Aktif', 'Menunggu', 'Selesai', 'Terlambat'],
                datasets: [{
                    data: [chartData.active, chartData.pending, chartData.completed, chartData.overdue],
                    backgroundColor: [
                        'rgb(59, 130, 246)', // blue
                        'rgb(234, 179, 8)',   // yellow
                        'rgb(34, 197, 94)',   // green
                        'rgb(239, 68, 68)'    // red
                    ],
                    borderWidth: 1,
                    borderColor: '#fff'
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
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        // Inisialisasi Bar Chart (hidden)
        const barCtx = document.getElementById('barChart').getContext('2d');
        const barChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Aktif', 'Menunggu', 'Selesai', 'Terlambat'],
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: [chartData.active, chartData.pending, chartData.completed, chartData.overdue],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(234, 179, 8, 0.7)',
                        'rgba(34, 197, 94, 0.7)',
                        'rgba(239, 68, 68, 0.7)'
                    ],
                    borderColor: [
                        'rgb(59, 130, 246)',
                        'rgb(234, 179, 8)',
                        'rgb(34, 197, 94)',
                        'rgb(239, 68, 68)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Toggle chart function
        function toggleChart(type) {
            const pieContainer = document.getElementById('pieChart').parentElement;
            const barContainer = document.getElementById('barChartContainer');
            
            if (type === 'pie') {
                pieContainer.classList.remove('hidden');
                barContainer.classList.add('hidden');
            } else {
                pieContainer.classList.add('hidden');
                barContainer.classList.remove('hidden');
            }
        }

        // Calendar functionality
        let currentMonth = new Date().getMonth();
        let currentYear = new Date().getFullYear();
        
        // Sample rental data for calendar
        const rentalDates = [
            @foreach($currentRentals as $rental)
            {
                start: '{{ $rental->start_date->format("Y-m-d") }}',
                end: '{{ $rental->end_date->format("Y-m-d") }}',
                title: '{{ $rental->tool->name }}',
                status: '{{ $rental->status }}'
            },
            @endforeach
            @foreach($upcomingReturns as $rental)
            {
                start: '{{ $rental->start_date->format("Y-m-d") }}',
                end: '{{ $rental->end_date->format("Y-m-d") }}',
                title: '{{ $rental->tool->name }}',
                status: '{{ $rental->status }}'
            },
            @endforeach
        ];

        function renderCalendar() {
            const calendarEl = document.getElementById('calendar');
            calendarEl.innerHTML = '';
            
            const firstDay = new Date(currentYear, currentMonth, 1);
            const lastDay = new Date(currentYear, currentMonth + 1, 0);
            const daysInMonth = lastDay.getDate();
            const firstDayIndex = firstDay.getDay();
            
            // Update calendar header
            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                               'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            document.querySelector('#calendar + .mt-4').previousElementSibling.querySelector('h3').textContent = 
                `${monthNames[currentMonth]} ${currentYear}`;
            
            // Add empty cells for days before first day of month
            for (let i = 0; i < firstDayIndex; i++) {
                const emptyCell = document.createElement('div');
                emptyCell.className = 'h-8 w-8';
                calendarEl.appendChild(emptyCell);
            }
            
            // Add days of the month
            for (let day = 1; day <= daysInMonth; day++) {
                const dayCell = document.createElement('div');
                dayCell.className = 'h-8 w-8 flex items-center justify-center text-sm rounded-full';
                
                const dateStr = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const currentDate = new Date(dateStr);
                
                // Check if today
                const today = new Date();
                if (currentDate.toDateString() === today.toDateString()) {
                    dayCell.classList.add('bg-blue-100', 'text-blue-600', 'font-semibold');
                } else {
                    dayCell.classList.add('text-gray-700');
                }
                
                // Check for rentals on this day
                let hasRental = false;
                let rentalStatus = '';
                
                for (const rental of rentalDates) {
                    const startDate = new Date(rental.start);
                    const endDate = new Date(rental.end);
                    
                    if (currentDate >= startDate && currentDate <= endDate) {
                        hasRental = true;
                        rentalStatus = rental.status;
                        break;
                    }
                }
                
                if (hasRental) {
                    if (rentalStatus === 'late') {
                        dayCell.classList.add('bg-red-500', 'text-white');
                    } else if (rentalStatus === 'waiting_return_approval') {
                        dayCell.classList.add('bg-purple-500', 'text-white');
                    } else {
                        dayCell.classList.add('bg-green-500', 'text-white');
                    }
                }
                
                dayCell.textContent = day;
                calendarEl.appendChild(dayCell);
            }
        }
        
        function prevMonth() {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar();
        }
        
        function nextMonth() {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar();
        }
        
        // Initial render
        renderCalendar();
    </script>
    @endpush
</x-app-layout>
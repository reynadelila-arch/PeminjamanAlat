<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail Peminjaman / Sewa Alat
        </h2>
        <div class="mt-2">
            <a href="{{ route('rentals.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                ← Kembali ke Daftar Peminjaman
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ===== SESSION ALERTS ===== --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg flex items-center gap-2">
                    <span>✅</span> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg flex items-center gap-2">
                    <span>❌</span> {{ session('error') }}
                </div>
            @endif
            @if(session('info'))
                <div class="mb-4 p-4 bg-blue-100 border border-blue-300 text-blue-800 rounded-lg flex items-center gap-2">
                    <span>ℹ️</span> {{ session('info') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">

                    {{-- ================= HEADER RENTAL ================= --}}
                    <div class="mb-6 pb-6 border-b flex justify-between items-start">
                        <div>
                            <h1 class="text-2xl font-bold">Peminjaman #{{ $rental->id }}</h1>
                            <p class="text-gray-600">Dibuat {{ $rental->created_at->format('d F Y H:i') }}</p>
                        </div>
                        <div class="text-right space-y-1">
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                                {{ $rental->approval_status === 'approved' ? 'bg-green-100 text-green-700' :
                                   ($rental->approval_status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                                   'bg-red-100 text-red-700') }}">
                                Persetujuan: {{ ucfirst($rental->approval_status) }}
                            </span>
                            <br>
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                                {{ $rental->status === 'active' ? 'bg-blue-100 text-blue-700' :
                                   ($rental->status === 'returned' ? 'bg-purple-100 text-purple-700' :
                                   'bg-gray-100 text-gray-700') }}">
                                Status: {{ ucfirst($rental->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                        {{-- ================= MAIN CONTENT ================= --}}
                        <div class="lg:col-span-2 space-y-6">

                            {{-- Peminjam --}}
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="font-semibold text-lg mb-4">Informasi Peminjam</h3>
                                <p><b>Nama:</b> {{ $rental->user->name }}</p>
                                <p><b>Email:</b> {{ $rental->user->email }}</p>
                            </div>

                            {{-- Detail Alat --}}
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="font-semibold text-lg mb-4">Detail Alat</h3>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-4 py-2 text-left">Alat</th>
                                                <th class="px-4 py-2 text-left">Jumlah</th>
                                                <th class="px-4 py-2 text-left">Harga/Hari</th>
                                                <th class="px-4 py-2 text-left">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y">
                                            @if($rental->tool)
                                            <tr>
                                                <td class="px-4 py-3">
                                                    <div class="font-medium">{{ $rental->tool->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $rental->tool->code }}</div>
                                                </td>
                                                <td class="px-4 py-3">{{ $rental->quantity }}</td>
                                                <td class="px-4 py-3">
                                                    @if($rental->rent_type === 'sewa')
                                                        Rp {{ number_format($rental->tool->rental_price, 0, ',', '.') }}
                                                    @else -
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 font-semibold">
                                                    @if($rental->rent_type === 'sewa')
                                                        Rp {{ number_format($rental->total_cost, 0, ',', '.') }}
                                                    @else
                                                        <span class="text-green-600">Gratis</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-4 pt-4 border-t flex justify-between">
                                    <div>
                                        <p class="font-semibold">Total Biaya</p>
                                        <p class="text-sm text-gray-500">
                                            {{ $rental->start_date->format('d M Y') }} – {{ $rental->end_date->format('d M Y') }}
                                        </p>
                                    </div>
                                    <div class="text-xl font-bold">
                                        @if($rental->rent_type === 'sewa')
                                            Rp {{ number_format($rental->total_cost, 0, ',', '.') }}
                                        @else GRATIS
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Alasan --}}
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="font-semibold text-lg mb-2">Alasan Peminjaman</h3>
                                <p>{{ $rental->reason }}</p>
                            </div>

                            {{-- ===== PEMBAYARAN SECTION ===== --}}
                            @if($rental->rent_type === 'sewa')
                            <div class="border-2 border-blue-200 rounded-lg p-6">
                                <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">
                                    💳 Pembayaran
                                </h3>

                                @php
                                    $activePayment = $rental->activePayment();
                                @endphp

                                @if($activePayment)
                                    {{-- Ada payment record --}}
                                    <div class="flex items-center gap-3 p-3 rounded-lg mb-4
                                        {{ $activePayment->status === 'paid' ? 'bg-green-50 text-green-700' :
                                           ($activePayment->status === 'unpaid' ? 'bg-yellow-50 text-yellow-700' :
                                           'bg-red-50 text-red-700') }}">
                                        <span class="text-2xl">
                                            @if($activePayment->status === 'paid') ✅
                                            @elseif($activePayment->status === 'unpaid') ⏳
                                            @else ❌ @endif
                                        </span>
                                        <div>
                                            <p class="font-semibold">
                                                @if($activePayment->status === 'paid') Lunas
                                                @elseif($activePayment->status === 'unpaid') Belum Dibayar
                                                @else {{ ucfirst($activePayment->status) }} @endif
                                            </p>
                                            @if($activePayment->payment_channel)
                                                <p class="text-xs">via {{ $activePayment->payment_channel }}</p>
                                            @endif
                                            @if($activePayment->payment_date)
                                                <p class="text-xs">Dibayar: {{ $activePayment->payment_date->format('d M Y') }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    @if($activePayment->status === 'unpaid' && $rental->canPay())
                                        <a href="{{ route('payments.createForRental', $rental) }}"
                                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                                            💳 Lanjutkan Pembayaran
                                        </a>
                                        <a href="{{ route('payments.checkStatus', $activePayment) }}"
                                           class="ml-2 inline-flex items-center gap-2 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition text-sm">
                                            🔄 Cek Status
                                        </a>
                                    @endif

                                @else
                                    {{-- Belum ada payment --}}
                                    @if($rental->canPay())
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                                            <p class="text-sm text-yellow-800">
                                                ⚠️ Peminjaman sudah disetujui, silakan lakukan pembayaran agar alat bisa dipinjam.
                                            </p>
                                        </div>
                                        <a href="{{ route('payments.createForRental', $rental) }}"
                                           class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                                            💳 Bayar Sekarang –
                                            Rp {{ number_format($rental->total_cost, 0, ',', '.') }}
                                        </a>
                                    @elseif($rental->approval_status === 'pending')
                                        <p class="text-sm text-gray-500 italic">
                                            Tombol pembayaran akan muncul setelah peminjaman disetujui admin.
                                        </p>
                                    @endif
                                @endif
                            </div>
                            @endif

                        </div>

                        {{-- ================= SIDEBAR ================= --}}
                        <div class="space-y-6">

                            {{-- Dokumen --}}
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="font-semibold text-lg mb-4">Dokumen</h3>
                                <a href="{{ Storage::url($rental->identity_file) }}" target="_blank"
                                   class="block mb-2 text-blue-600 hover:underline text-sm">
                                    📄 Lihat Identitas
                                </a>
                                <a href="{{ Storage::url($rental->self_photo) }}" target="_blank"
                                   class="block text-blue-600 hover:underline text-sm">
                                    🤳 Lihat Foto Diri
                                </a>
                            </div>

                            {{-- Status --}}
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="font-semibold text-lg mb-3">Status Detail</h3>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Persetujuan</span>
                                        <span class="font-medium">{{ ucfirst($rental->approval_status) }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Status</span>
                                        <span class="font-medium">{{ ucfirst($rental->status) }}</span>
                                    </div>
                                    @if($rental->approved_by)
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Disetujui oleh</span>
                                        <span class="font-medium">{{ $rental->approver->name ?? '-' }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Riwayat Pembayaran --}}
                            @if($rental->payments->isNotEmpty())
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="font-semibold text-lg mb-4">Riwayat Pembayaran</h3>
                                @foreach($rental->payments as $pay)
                                <div class="text-sm border rounded p-3 mb-2
                                    {{ $pay->status === 'paid' ? 'border-green-200 bg-green-50' :
                                       ($pay->status === 'pending' ? 'border-yellow-200 bg-yellow-50' :
                                       'border-red-200 bg-red-50') }}">
                                    <div class="flex justify-between">
                                        <span class="font-medium">{{ $pay->status_label }}</span>
                                        <span>Rp {{ number_format($pay->amount, 0, ',', '.') }}</span>
                                    </div>
                                    @if($pay->payment_channel)
                                        <p class="text-xs text-gray-500 mt-1">{{ $pay->payment_channel }}</p>
                                    @endif
                                    @if($pay->payment_date)
                                        <p class="text-xs text-gray-400">{{ $pay->payment_date->format('d M Y') }}</p>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endif

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            💳 Pembayaran Peminjaman #{{ $rental->id }}
        </h2>
        <div class="mt-1">
            <a href="{{ route('rentals.show', $rental) }}" class="text-sm text-blue-600 hover:underline">
                ← Kembali ke Detail Peminjaman
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ===== INFO PEMINJAMAN ===== --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    📦 Ringkasan Peminjaman
                </h3>

                <div class="space-y-2 text-sm text-gray-700">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Alat</span>
                        <span class="font-medium">{{ $rental->tool->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Jumlah</span>
                        <span>{{ $rental->quantity }} unit</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Periode</span>
                        <span>
                            {{ $rental->start_date->format('d M Y') }}
                            –
                            {{ $rental->end_date->format('d M Y') }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Durasi</span>
                        <span>{{ $rental->start_date->diffInDays($rental->end_date) + 1 }} hari</span>
                    </div>
                    <div class="border-t pt-2 mt-2 flex justify-between font-semibold text-base">
                        <span>Total Biaya</span>
                        <span class="text-blue-700">
                            Rp {{ number_format($rental->total_cost, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- ===== STATUS PEMBAYARAN ===== --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    💳 Status Pembayaran
                </h3>

                <div id="payment-status-box"
                     class="flex items-center gap-3 p-3 rounded-lg mb-4
                            {{ $payment->status === 'paid' ? 'bg-green-50 text-green-700' :
                               ($payment->status === 'unpaid' ? 'bg-yellow-50 text-yellow-700' :
                               'bg-red-50 text-red-700') }}">
                    <span class="text-2xl" id="status-icon">
                        @if($payment->status === 'paid') ✅
                        @elseif($payment->status === 'unpaid') ⏳
                        @else ❌
                        @endif
                    </span>
                    <div>
                        <p class="font-semibold" id="status-text">
                            @if($payment->status === 'paid') Pembayaran Berhasil
                            @elseif($payment->status === 'unpaid') Belum Dibayar
                            @else Pembayaran {{ ucfirst($payment->status) }}
                            @endif
                        </p>
                        <p class="text-xs" id="status-desc">
                            @if($payment->status === 'unpaid')
                                Klik tombol di bawah untuk membayar via Midtrans
                            @elseif($payment->status === 'paid')
                                Dibayar pada {{ $payment->payment_date?->format('d M Y') }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="text-xs text-gray-400 mb-4 space-y-1">
                    <p>Order ID: <span class="font-mono">{{ $payment->midtrans_order_id }}</span></p>
                    @if($payment->payment_channel)
                    <p>Metode: {{ $payment->payment_channel }}</p>
                    @endif
                    @if($payment->expired_at)
                    <p>Batas Waktu: {{ $payment->expired_at->format('d M Y H:i') }}</p>
                    @endif
                </div>

                {{-- Tombol Bayar (hanya jika masih unpaid) --}}
                @if($payment->status === 'unpaid')
                <div class="space-y-3">
                    <button id="pay-button"
                            class="w-full py-3 px-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg flex items-center justify-center gap-2 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        Bayar Sekarang
                    </button>

                    <button id="check-status-btn"
                            onclick="checkPaymentStatus()"
                            class="w-full py-2 px-6 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg flex items-center justify-center gap-2 transition text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span id="check-btn-text">Cek Status Pembayaran</span>
                    </button>
                </div>
                @endif

                @if($payment->status === 'paid')
                <a href="{{ route('rentals.show', $rental) }}"
                   class="block w-full text-center py-3 px-6 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition">
                    Lihat Detail Peminjaman →
                </a>
                @endif

                @if(in_array($payment->status, ['failed', 'expired']))
                <a href="{{ route('payments.createForRental', $rental) }}"
                   class="block w-full text-center py-3 px-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    Coba Bayar Lagi
                </a>
                @endif
            </div>

            {{-- ===== INFO ===== --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-700">
                <p class="font-semibold mb-1">ℹ️ Informasi Pembayaran</p>
                <ul class="list-disc list-inside space-y-1 text-xs">
                    <li>Pembayaran dapat dilakukan melalui berbagai metode: Transfer Bank, QRIS, E-Wallet, dll.</li>
                    <li>Status akan otomatis terupdate setelah kamu klik "Cek Status Pembayaran".</li>
                    <li>Peminjaman akan menjadi <strong>Aktif</strong> setelah pembayaran berhasil.</li>
                    <li>Jika ada masalah, hubungi admin.</li>
                </ul>
            </div>

        </div>
    </div>

    {{-- ===== MIDTRANS SNAP ===== --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ $clientKey }}"></script>

    <script>
        const snapToken  = "{{ $snapToken }}";
        const checkUrl   = "{{ route('payments.checkStatus', $payment) }}";
        const finishUrl  = "{{ route('payments.finish') }}";
        const detailUrl  = "{{ route('rentals.show', $rental) }}";

        // ===== Buka Midtrans Snap Popup =====
        document.getElementById('pay-button')?.addEventListener('click', function () {
            snap.pay(snapToken, {
                onSuccess: function (result) {
                    // Setelah sukses, arahkan ke endpoint finish untuk sync status
                    window.location.href = finishUrl + '?order_id=' + result.order_id;
                },
                onPending: function (result) {
                    updateStatusUI('pending', 'Menunggu Pembayaran', 'Pembayaran sedang diproses, silakan cek status.');
                },
                onError: function (result) {
                    updateStatusUI('failed', 'Pembayaran Gagal', 'Terjadi kesalahan. Silakan coba lagi.');
                },
                onClose: function () {
                    // User menutup popup, cek status ke server
                    checkPaymentStatus();
                }
            });
        });

        // ===== Cek Status via AJAX =====
        async function checkPaymentStatus() {
            const btn     = document.getElementById('check-status-btn');
            const btnText = document.getElementById('check-btn-text');

            if (btn) {
                btn.disabled = true;
                btnText.textContent = 'Mengecek...';
            }

            try {
                const res  = await fetch(checkUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                });
                const data = await res.json();

                if (data.status === 'paid') {
                    // Redirect ke halaman detail setelah paid
                    window.location.href = detailUrl + '?payment=success';
                } else if (data.status === 'pending') {
                    updateStatusUI('pending', 'Menunggu Pembayaran', data.message);
                } else {
                    updateStatusUI(data.status, 'Pembayaran ' + capitalize(data.status), data.message);
                }
            } catch (err) {
                alert('Gagal mengecek status. Coba lagi.');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btnText.textContent = 'Cek Status Pembayaran';
                }
            }
        }

        // ===== Update UI Status =====
        function updateStatusUI(status, title, desc) {
            const box  = document.getElementById('payment-status-box');
            const icon = document.getElementById('status-icon');
            const text = document.getElementById('status-text');
            const d    = document.getElementById('status-desc');

            const colors = {
                paid:    'bg-green-50 text-green-700',
                pending: 'bg-yellow-50 text-yellow-700',
                failed:  'bg-red-50 text-red-700',
                expired: 'bg-gray-50 text-gray-700',
            };

            const icons = {
                paid:    '✅',
                pending: '⏳',
                failed:  '❌',
                expired: '⌛',
            };

            box.className = 'flex items-center gap-3 p-3 rounded-lg mb-4 ' + (colors[status] || colors.pending);
            icon.textContent = icons[status] || '❓';
            text.textContent = title;
            d.textContent    = desc;
        }

        function capitalize(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        // Auto cek status setiap 30 detik jika masih unpaid
        @if($payment->status === 'unpaid')
        setInterval(checkPaymentStatus, 30000);
        @endif
    </script>
</x-app-layout>
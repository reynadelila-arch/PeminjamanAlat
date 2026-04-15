<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">📝 Form Peminjaman dari Keranjang</h2>
            <a href="{{ route('cart.index') }}" class="text-sm text-blue-600 hover:underline">
                ← Kembali ke Keranjang
            </a>
        </div>
    </x-slot>

    @if(session('error'))
        <div class="max-w-4xl mx-auto px-6 mt-4">
            <div class="p-4 bg-red-100 text-red-700 rounded-lg">❌ {{ session('error') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="max-w-4xl mx-auto px-6 mt-4">
            <div class="p-4 bg-red-100 text-red-700 rounded-lg">
                <strong>Validasi Error:</strong>
                <ul class="mt-1 list-disc list-inside">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg">
                <div class="p-6 space-y-6">

                    {{-- Prosedur --}}
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <p class="text-sm font-semibold text-blue-800">PENTING: Prosedur Peminjaman</p>
                        <ol class="mt-1 text-sm text-blue-700 list-decimal list-inside space-y-0.5">
                            <li>Periksa daftar alat di bawah</li>
                            <li>Pilih tanggal mulai dan selesai</li>
                            <li>Ajukan — tunggu persetujuan admin</li>
                            <li>Setelah disetujui: upload foto kondisi alat sebelum dipinjam</li>
                        </ol>
                    </div>

                    <form method="POST" action="{{ route('rentals.store') }}" id="checkoutForm" class="space-y-6">
                        @csrf

                        {{-- ===== DAFTAR ALAT DARI KERANJANG ===== --}}
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">🔧 Alat yang Dipinjam</h3>

                            <div class="space-y-3">
                                @foreach($cartItems as $index => $item)
                                <input type="hidden" name="tools[{{ $index }}][tool_id]" value="{{ $item->tool->id }}">

                                <div class="flex items-center gap-4 border border-gray-200 rounded-lg p-4 bg-gray-50">

                                    {{-- Foto --}}
                                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex-shrink-0 overflow-hidden">
                                        @if($item->tool->photo)
                                            <img src="{{ asset('storage/'.$item->tool->photo) }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">🔧</div>
                                        @endif
                                    </div>

                                    {{-- Info --}}
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800">{{ $item->tool->name }}</p>
                                        <p class="text-xs text-gray-500">
                                            {{ $item->tool->category->name ?? '-' }} •
                                            Rp {{ number_format($item->tool->rental_price, 0, ',', '.') }}/hari
                                        </p>
                                    </div>

                                    {{-- Jumlah (bisa diubah) --}}
                                    <div class="flex items-center gap-2">
                                        <label class="text-sm text-gray-600">Jumlah:</label>
                                        <input type="number"
                                               name="tools[{{ $index }}][quantity]"
                                               value="{{ $item->quantity }}"
                                               min="1"
                                               max="{{ $item->tool->stock_available }}"
                                               class="w-16 border border-gray-300 rounded text-center text-sm p-1 toolQty"
                                               data-price="{{ $item->tool->rental_price }}"
                                               oninput="calculateTotal()">
                                        <span class="text-xs text-gray-400">
                                            / {{ $item->tool->stock_available }} stok
                                        </span>
                                    </div>

                                    {{-- Subtotal --}}
                                    <div class="text-right min-w-[100px]">
                                        <p class="text-xs text-gray-500">Subtotal/hari</p>
                                        <p class="font-semibold text-blue-700 item-subtotal">
                                            Rp {{ number_format($item->tool->rental_price * $item->quantity, 0, ',', '.') }}
                                        </p>
                                    </div>

                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- ===== TANGGAL & ALASAN ===== --}}
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">📅 Jadwal & Biaya</h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Tanggal Mulai *
                                    </label>
                                    <input type="date" id="startDate" name="start_date"
                                           class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500"
                                           min="{{ date('Y-m-d') }}" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Tanggal Selesai *
                                    </label>
                                    <input type="date" id="endDate" name="end_date"
                                           class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500"
                                           min="{{ date('Y-m-d') }}" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Total Biaya
                                        <span id="totalNote" class="text-xs text-gray-400 font-normal"></span>
                                    </label>
                                    <input type="text" id="grandTotal" readonly
                                           class="w-full border-gray-300 rounded-md bg-gray-100 p-2 font-bold text-blue-700 text-sm"
                                           placeholder="Pilih tanggal">
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Alasan Peminjaman *
                                </label>
                                <textarea name="reason" rows="3" required
                                          class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500"
                                          placeholder="Jelaskan tujuan penggunaan alat..."></textarea>
                            </div>
                        </div>

                        {{-- ===== VOUCHER ===== --}}
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">
                                🎟️ Kode Voucher
                                <span class="text-sm font-normal text-gray-400">(opsional)</span>
                            </h3>
                            <p class="text-xs text-gray-500 mb-4">
                                Masukkan kode voucher jika ingin peminjaman gratis.
                            </p>

                            <div class="flex gap-3 items-start max-w-md">
                                <input type="text" name="voucher_code" id="voucherCode"
                                       class="flex-1 border-gray-300 rounded-md shadow-sm p-2 uppercase font-mono tracking-widest text-sm focus:border-blue-500"
                                       placeholder="Kode voucher"
                                       autocomplete="off"
                                       oninput="this.value = this.value.toUpperCase()">
                                <button type="button" onclick="applyVoucher()"
                                        class="px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-gray-700 whitespace-nowrap">
                                    Terapkan
                                </button>
                                <button type="button" id="clearVoucherBtn" onclick="clearVoucher()"
                                        class="hidden px-4 py-2 bg-red-100 text-red-700 text-sm font-semibold rounded-md hover:bg-red-200 whitespace-nowrap">
                                    Hapus
                                </button>
                            </div>
                            <p id="voucherMsg" class="mt-1 text-xs hidden"></p>
                            <div id="voucherBadge"
                                 class="hidden mt-3 inline-flex items-center gap-2 px-3 py-1.5 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                🎟️ Voucher diterapkan — Peminjaman GRATIS
                            </div>
                        </div>

                        <input type="hidden" name="rent_type" id="rentTypeInput" value="sewa">

                        {{-- ===== TOMBOL ===== --}}
                        <div class="flex gap-3 justify-end">
                            <a href="{{ route('cart.index') }}"
                               class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">
                                Kembali
                            </a>
                            <button type="button" onclick="submitForm()"
                                    class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                                🚀 Ajukan Peminjaman
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const startDate     = document.getElementById('startDate');
        const endDate       = document.getElementById('endDate');
        const grandTotal    = document.getElementById('grandTotal');
        const totalNote     = document.getElementById('totalNote');
        const rentTypeInput = document.getElementById('rentTypeInput');

        function getDays() {
            if (!startDate.value || !endDate.value) return null;
            const s = new Date(startDate.value), e = new Date(endDate.value);
            return e >= s ? Math.floor((e - s) / 86400000) + 1 : null;
        }

        function formatRp(n) { return 'Rp ' + n.toLocaleString('id-ID'); }

        function isVoucherApplied() {
            return !document.getElementById('voucherBadge').classList.contains('hidden');
        }

        function calculateTotal() {
            const days   = getDays();
            const gratis = isVoucherApplied();
            let   total  = 0;

            document.querySelectorAll('.toolQty').forEach(input => {
                const price    = parseInt(input.dataset.price || 0);
                const qty      = parseInt(input.value) || 1;
                const subtotal = price * qty;
                total += subtotal;

                // Update tampilan subtotal per baris
                const row    = input.closest('.flex');
                const label  = row?.querySelector('.item-subtotal');
                if (label) {
                    label.textContent = gratis ? 'Gratis' : formatRp(subtotal) + '/hari';
                }
            });

            if (gratis) {
                grandTotal.value = 'GRATIS 🎟️';
                grandTotal.className = grandTotal.className.replace('text-blue-700', 'text-green-700');
                rentTypeInput.value = 'gratis';
                totalNote.textContent = '';
            } else {
                grandTotal.className = grandTotal.className.replace('text-green-700', 'text-blue-700');
                rentTypeInput.value = 'sewa';
                if (days !== null) {
                    grandTotal.value  = formatRp(total * days);
                    totalNote.textContent = `(${days} hari)`;
                } else {
                    grandTotal.value  = formatRp(total) + '/hari';
                    totalNote.textContent = '← pilih tanggal';
                }
            }
        }

        function applyVoucher() {
            const code  = document.getElementById('voucherCode').value.trim();
            const badge = document.getElementById('voucherBadge');
            const clear = document.getElementById('clearVoucherBtn');
            if (!code) { showVoucherMsg('Masukkan kode voucher.', 'red'); return; }

            fetch(`/vouchers/check?code=${encodeURIComponent(code)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.valid) {
                    badge.classList.remove('hidden');
                    clear.classList.remove('hidden');
                    showVoucherMsg('', '');
                    calculateTotal();
                } else {
                    clearVoucher();
                    showVoucherMsg(data.message || 'Kode tidak valid.', 'red');
                }
            })
            .catch(() => {
                badge.classList.remove('hidden');
                clear.classList.remove('hidden');
                calculateTotal();
            });
        }

        function clearVoucher() {
            document.getElementById('voucherCode').value = '';
            document.getElementById('voucherBadge').classList.add('hidden');
            document.getElementById('clearVoucherBtn').classList.add('hidden');
            showVoucherMsg('', '');
            calculateTotal();
        }

        function showVoucherMsg(text, color) {
            const el = document.getElementById('voucherMsg');
            el.textContent  = text;
            el.className    = `mt-1 text-xs font-medium ${color === 'red' ? 'text-red-600' : 'text-green-600'} ${text ? '' : 'hidden'}`;
        }

        function submitForm() {
            if (!startDate.value || !endDate.value) {
                alert('Harap isi tanggal mulai dan selesai.'); return;
            }
            if (getDays() === null) {
                alert('Tanggal selesai tidak boleh sebelum tanggal mulai.'); return;
            }
            if (confirm('Ajukan peminjaman semua alat di keranjang?')) {
                // Kosongkan keranjang via AJAX setelah submit berhasil
                document.getElementById('checkoutForm').submit();
            }
        }

        startDate.addEventListener('change', () => { endDate.min = startDate.value; calculateTotal(); });
        endDate.addEventListener('change', calculateTotal);

        document.addEventListener('DOMContentLoaded', () => {
            const today = new Date().toISOString().split('T')[0];
            startDate.value = today;
            startDate.min   = today;
            endDate.min     = today;
            const d = new Date(); d.setDate(d.getDate() + 3);
            endDate.value = d.toISOString().split('T')[0];
            calculateTotal();
        });
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Form Peminjaman Alat
        </h2>
    </x-slot>
<br>

    @if(session('error'))
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <strong>Error!</strong> {{ session('error') }}
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <strong>Validasi Error:</strong>
            <ul class="mt-1 list-disc list-inside">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 space-y-6">

                    {{-- ===== PROSEDUR ===== --}}
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <div class="flex gap-3">
                            <svg class="h-5 w-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">PENTING: Prosedur Peminjaman</p>
                                <ol class="mt-1 text-sm text-blue-700 list-decimal list-inside space-y-0.5">
                                    <li>Ajukan peminjaman melalui form ini</li>
                                    <li>Tunggu persetujuan admin</li>
                                    <li>Setelah disetujui: upload foto kondisi alat sebelum dipinjam</li>
                                    <li>Setelah selesai: upload foto sesudah, lalu ajukan pengembalian</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    {{-- ===== INFO DOKUMEN ===== --}}
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-start gap-3">
                        <svg class="h-5 w-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-green-800">✅ Data Diri Sudah Terverifikasi</p>
                            <p class="text-xs text-green-700 mt-0.5">
                                Dokumen identitas diambil otomatis dari profil Anda.
                                <a href="{{ route('profile.edit') }}" class="underline hover:text-green-900">Perbarui di profil →</a>
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('rentals.store') }}" id="rentalForm" class="space-y-6">
                        @csrf

                        {{-- ===== PILIH ALAT ===== --}}
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">🔧 Pilih Alat</h3>

                            <div id="toolsContainer" class="space-y-3">
                                {{-- Baris alat pertama --}}
                                <div class="tool-item border border-gray-200 rounded-lg p-4 bg-gray-50">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

                                        <div class="md:col-span-1">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Alat *</label>
                                            <select name="tools[0][tool_id]"
                                                    class="toolSelect w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500" required>
                                                <option value="">-- Pilih Alat --</option>
                                                @foreach($tools as $tool)
                                                    <option value="{{ $tool->id }}"
                                                            data-price="{{ $tool->rental_price }}"
                                                            data-stock="{{ $tool->stock_available }}"
                                                            data-name="{{ $tool->name }}"
                                                            {{ request()->tool_id == $tool->id ? 'selected' : '' }}>
                                                        {{ $tool->name }} (Stok: {{ $tool->stock_available }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah *</label>
                                            <input type="number" name="tools[0][quantity]"
                                                   class="quantity w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500"
                                                   min="1" value="1" required>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                Harga Sewa / Hari
                                            </label>
                                            <input type="text" class="price w-full border-gray-300 rounded-md bg-gray-100 p-2 text-sm"
                                                   readonly placeholder="Pilih alat">
                                        </div>
                                    </div>

                                    <div class="stock-warning mt-2 hidden">
                                        <p class="text-xs text-red-600 font-medium"></p>
                                    </div>

                                    <button type="button" class="removeTool mt-2 text-xs text-red-500 hover:text-red-700 hidden">
                                        × Hapus alat ini
                                    </button>
                                </div>
                            </div>

                            <button type="button" id="addTool"
                                    class="mt-3 px-4 py-2 bg-blue-100 text-blue-700 text-xs font-semibold rounded-md hover:bg-blue-200">
                                + Tambah Alat Lainnya
                            </button>
                        </div>

                        {{-- ===== TANGGAL & TOTAL ===== --}}
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">📅 Jadwal & Biaya</h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai *</label>
                                    <input type="date" id="startDate" name="start_date"
                                           class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500"
                                           min="{{ date('Y-m-d') }}" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai *</label>
                                    <input type="date" id="endDate" name="end_date"
                                           class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500"
                                           min="{{ date('Y-m-d') }}" required>
                                </div>

                                {{-- Total — satu kotak saja, berubah sesuai status voucher --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Total Biaya
                                        <span id="totalNote" class="text-xs font-normal text-gray-400"></span>
                                    </label>
                                    <input type="text" id="grandTotal"
                                           class="w-full border-gray-300 rounded-md bg-gray-100 p-2 font-bold text-blue-700 text-sm"
                                           readonly placeholder="—">
                                </div>
                            </div>

                            {{-- Input tersembunyi untuk rent_type — dikontrol JS --}}
                            <input type="hidden" name="rent_type" id="rentTypeInput" value="sewa">

                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Peminjaman *</label>
                                <textarea name="reason" rows="3" required
                                          class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500"
                                          placeholder="Jelaskan tujuan penggunaan alat..."></textarea>
                            </div>
                        </div>

                        {{-- ===== VOUCHER ===== --}}
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">🎟️ Kode Voucher <span class="text-sm font-normal text-gray-400">(opsional — untuk peminjaman gratis)</span></h3>
                            <p class="text-xs text-gray-500 mb-4">Masukkan kode voucher jika Anda memilikinya. Tanpa voucher, peminjaman akan dikenakan biaya sewa.</p>

                            <div class="flex gap-3 items-start max-w-md">
                                <div class="flex-1">
                                    <input type="text" name="voucher_code" id="voucherCode"
                                           class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500 uppercase tracking-widest text-sm font-mono"
                                           placeholder="Masukkan kode voucher"
                                           value="{{ old('voucher_code') }}"
                                           autocomplete="off"
                                           oninput="this.value = this.value.toUpperCase()">
                                    {{-- Error voucher dari server --}}
                                    @if(session('voucher_error'))
                                        <p class="mt-1 text-xs text-red-600">{{ session('voucher_error') }}</p>
                                    @endif
                                    <p id="voucherMsg" class="mt-1 text-xs hidden"></p>
                                </div>
                                <button type="button" onclick="applyVoucher()"
                                        class="px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-gray-700 whitespace-nowrap">
                                    Terapkan
                                </button>
                                <button type="button" id="clearVoucherBtn" onclick="clearVoucher()"
                                        class="hidden px-4 py-2 bg-red-100 text-red-700 text-sm font-semibold rounded-md hover:bg-red-200 whitespace-nowrap">
                                    Hapus
                                </button>
                            </div>

                            {{-- Badge status voucher --}}
                            <div id="voucherBadge" class="hidden mt-3 inline-flex items-center gap-2 px-3 py-1.5 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                🎟️ Voucher diterapkan — Peminjaman GRATIS
                            </div>
                        </div>

                        {{-- ===== TOMBOL ===== --}}
                        <div class="flex justify-end">
                            <x-primary-button type="button" onclick="validateAndSubmit()" class="px-6 py-3">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                Ajukan Peminjaman
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        let toolIndex   = 1;
        let voucherValid = false;  // true kalau voucher sudah diverifikasi client-side

        const startDate     = document.getElementById('startDate');
        const endDate       = document.getElementById('endDate');
        const grandTotal    = document.getElementById('grandTotal');
        const totalNote     = document.getElementById('totalNote');
        const rentTypeInput = document.getElementById('rentTypeInput');
        const rentalForm    = document.getElementById('rentalForm');
        const toolsContainer= document.getElementById('toolsContainer');

        // ---- Helpers ----
        function getDays() {
            if (!startDate.value || !endDate.value) return null;
            const s = new Date(startDate.value), e = new Date(endDate.value);
            return e >= s ? Math.floor((e - s) / 86400000) + 1 : null;
        }

        function formatRp(n) { return 'Rp ' + n.toLocaleString('id-ID'); }

        function isVoucherApplied() {
            return document.getElementById('voucherBadge').classList.contains('hidden') === false;
        }

        // ---- Hitung total ----
        function calculate() {
            const days   = getDays();
            const gratis = isVoucherApplied();
            let   total  = 0;
            let   hasErr = false;

            document.querySelectorAll('.tool-item').forEach(item => {
                const select = item.querySelector('.toolSelect');
                const qty    = item.querySelector('.quantity');
                const priceEl= item.querySelector('.price');
                const warnDiv= item.querySelector('.stock-warning');
                const warnTxt= item.querySelector('.stock-warning p');
                const opt    = select.options[select.selectedIndex];

                if (!opt || !opt.value) { priceEl.value = ''; return; }

                const price    = parseInt(opt.dataset.price || 0);
                const stock    = parseInt(opt.dataset.stock || 0);
                const toolName = opt.dataset.name || 'alat';
                let   quantity = parseInt(qty.value) || 1;

                if (quantity > stock) {
                    qty.value = stock > 0 ? stock : 1;
                    quantity  = parseInt(qty.value);
                    warnDiv.classList.remove('hidden');
                    warnTxt.textContent = `Stok ${toolName} hanya ${stock}.`;
                    hasErr = true;
                } else if (quantity < 1) {
                    qty.value = 1; quantity = 1;
                    warnDiv.classList.remove('hidden');
                    warnTxt.textContent = 'Jumlah minimal 1.';
                    hasErr = true;
                } else {
                    warnDiv.classList.add('hidden');
                }

                if (gratis) {
                    priceEl.value = 'Gratis (Voucher)';
                } else {
                    priceEl.value = formatRp(price) + '/hari';
                    total += price * quantity * (days ?? 1);
                }
            });

            // Update grand total
            if (gratis) {
                grandTotal.value = 'GRATIS 🎟️';
                grandTotal.classList.replace('text-blue-700', 'text-green-700');
                totalNote.textContent = '';
                rentTypeInput.value = 'gratis';
            } else {
                grandTotal.classList.replace('text-green-700', 'text-blue-700');
                rentTypeInput.value = 'sewa';
                if (days !== null) {
                    grandTotal.value = formatRp(total);
                    totalNote.textContent = `(${days} hari)`;
                } else {
                    grandTotal.value = formatRp(total) + '/hari';
                    totalNote.textContent = '← pilih tanggal untuk total';
                }
            }

            return !hasErr;
        }

        // ---- Voucher ----
        function applyVoucher() {
            const code = document.getElementById('voucherCode').value.trim();
            const msg  = document.getElementById('voucherMsg');
            const badge= document.getElementById('voucherBadge');
            const clearBtn = document.getElementById('clearVoucherBtn');

            if (!code) {
                showVoucherMsg('Masukkan kode voucher terlebih dahulu.', 'red');
                return;
            }

            // Verifikasi ke server via fetch
            fetch(`/vouchers/check?code=${encodeURIComponent(code)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.valid) {
                    badge.classList.remove('hidden');
                    clearBtn.classList.remove('hidden');
                    showVoucherMsg('', '');
                    calculate();
                } else {
                    clearVoucher();
                    showVoucherMsg(data.message || 'Kode voucher tidak valid.', 'red');
                }
            })
            .catch(() => {
                // Fallback: biarkan server yang validasi saat submit
                badge.classList.remove('hidden');
                clearBtn.classList.remove('hidden');
                calculate();
            });
        }

        function clearVoucher() {
            document.getElementById('voucherCode').value = '';
            document.getElementById('voucherBadge').classList.add('hidden');
            document.getElementById('clearVoucherBtn').classList.add('hidden');
            showVoucherMsg('', '');
            calculate();
        }

        function showVoucherMsg(text, color) {
            const el = document.getElementById('voucherMsg');
            el.textContent = text;
            el.className   = `mt-1 text-xs font-medium ${color === 'red' ? 'text-red-600' : 'text-green-600'} ${text ? '' : 'hidden'}`;
        }

        // ---- Event listeners ----
        startDate.addEventListener('change', () => { endDate.min = startDate.value; calculate(); });
        endDate.addEventListener('change', calculate);
        toolsContainer.addEventListener('change', e => {
            if (e.target.classList.contains('toolSelect') || e.target.classList.contains('quantity')) calculate();
        });
        toolsContainer.addEventListener('input', e => {
            if (e.target.classList.contains('quantity')) calculate();
        });

        // ---- Tambah alat ----
        document.getElementById('addTool').addEventListener('click', () => {
            const clone = toolsContainer.querySelector('.tool-item').cloneNode(true);
            clone.querySelector('.toolSelect').name = `tools[${toolIndex}][tool_id]`;
            clone.querySelector('.toolSelect').selectedIndex = 0;
            clone.querySelector('.quantity').name  = `tools[${toolIndex}][quantity]`;
            clone.querySelector('.quantity').value = 1;
            clone.querySelector('.price').value    = '';
            clone.querySelector('.stock-warning').classList.add('hidden');
            clone.querySelector('.removeTool').classList.remove('hidden');
            toolsContainer.appendChild(clone);
            toolIndex++;
            calculate();
        });

        document.addEventListener('click', e => {
            if (e.target.classList.contains('removeTool') && toolsContainer.children.length > 1) {
                e.target.closest('.tool-item').remove();
                calculate();
            }
        });

        // ---- Submit ----
        function validateAndSubmit() {
            if (!startDate.value || !endDate.value) {
                alert('Harap isi tanggal mulai dan tanggal selesai.'); return;
            }
            let hasTool = false;
            document.querySelectorAll('.toolSelect').forEach(s => { if (s.value) hasTool = true; });
            if (!hasTool) { alert('Harap pilih minimal 1 alat.'); return; }
            if (!calculate()) { alert('Ada masalah stok alat. Periksa kembali.'); return; }

            if (confirm('Ajukan peminjaman? Stok dikurangi setelah admin menyetujui.')) {
                rentalForm.submit();
            }
        }

        // ---- Init ----
        document.addEventListener('DOMContentLoaded', () => {
            const today = new Date().toISOString().split('T')[0];
            startDate.value = today; startDate.min = today; endDate.min = today;
            const d = new Date(); d.setDate(d.getDate() + 3);
            endDate.value = d.toISOString().split('T')[0];
            calculate();
        });

        rentalForm.addEventListener('keypress', e => {
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') e.preventDefault();
        });
    </script>
</x-app-layout>
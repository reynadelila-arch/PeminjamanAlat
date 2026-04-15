<x-app-layout>
    <div class="py-8 px-6">

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg">❌ {{ session('error') }}</div>
        @endif

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="glass p-6 border-l-4 border-blue-400">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Total Voucher</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $vouchers->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-green-400">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Voucher Aktif</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $vouchers->filter(fn($v) => $v->isValid())->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-yellow-400">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Nonaktif</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $vouchers->filter(fn($v) => !$v->isValid())->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-purple-400">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-5-5A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Total Dipakai</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $vouchers->sum('used_count') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- FORM BUAT VOUCHER --}}
        <div class="glass p-6 mb-8">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">➕ Buat Voucher Baru</h3>
            <form method="POST" action="{{ route('vouchers.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Voucher *</label>
                    <input type="text" name="code" required
                           class="w-full border-slate-200 rounded-lg p-2.5 uppercase tracking-widest font-mono focus:border-slate-400 focus:ring-slate-400 bg-white/70"
                           placeholder="GRATIS2025"
                           oninput="this.value=this.value.toUpperCase()"
                           value="{{ old('code') }}">
                    <x-input-error :messages="$errors->get('code')" class="mt-1"/>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan</label>
                    <input type="text" name="description"
                           class="w-full border-slate-200 rounded-lg p-2.5 focus:border-slate-400 focus:ring-slate-400 bg-white/70"
                           placeholder="Voucher untuk mahasiswa baru"
                           value="{{ old('description') }}">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Maks. Penggunaan
                        <span class="text-slate-400 font-normal">(kosongkan = unlimited)</span>
                    </label>
                    <input type="number" name="max_uses" min="1"
                           class="w-full border-slate-200 rounded-lg p-2.5 focus:border-slate-400 focus:ring-slate-400 bg-white/70"
                           placeholder="10"
                           value="{{ old('max_uses') }}">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Berlaku Sampai
                        <span class="text-slate-400 font-normal">(kosongkan = tidak expired)</span>
                    </label>
                    <input type="date" name="expires_at" min="{{ date('Y-m-d') }}"
                           class="w-full border-slate-200 rounded-lg p-2.5 focus:border-slate-400 focus:ring-slate-400 bg-white/70"
                           value="{{ old('expires_at') }}">
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm hover:shadow">
                        + Buat Voucher
                    </button>
                </div>
            </form>
        </div>

        {{-- TABEL VOUCHER --}}
        <div class="glass">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-slate-800">Daftar Voucher</h3>
                <div class="relative">
                    <input type="text" id="searchInput"
                           placeholder="Cari voucher..."
                           class="glass-input border border-slate-200 rounded-lg pl-10 pr-4 py-2 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400 shadow-sm w-64">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-slate-500 bg-white/50">
                        <tr>
                            <th class="px-6 py-3 text-left">Kode</th>
                            <th class="px-6 py-3 text-left">Keterangan</th>
                            <th class="px-6 py-3 text-center">Dipakai / Maks</th>
                            <th class="px-6 py-3 text-center">Berlaku Sampai</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($vouchers as $v)
                        <tr class="hover:bg-white/40 transition">
                            <td class="px-6 py-4 font-mono font-bold tracking-widest text-slate-800">
                                {{ $v->code }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $v->description ?: '-' }}</td>
                            <td class="px-6 py-4 text-center text-slate-700">
                                {{ $v->used_count }} / {{ $v->max_uses ?? '∞' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($v->expires_at)
                                    <span class="{{ $v->expires_at->isPast() ? 'text-red-600 font-semibold' : 'text-slate-700' }}">
                                        {{ $v->expires_at->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($v->isValid())
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <form method="POST" action="{{ route('vouchers.toggle', $v) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="text-xs px-3 py-1.5 rounded-lg font-medium transition {{ $v->is_active ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                            {{ $v->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('vouchers.destroy', $v) }}"
                                          onsubmit="return confirm('Hapus voucher {{ $v->code }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="text-xs px-3 py-1.5 bg-red-100 text-red-700 rounded-lg font-medium hover:bg-red-200 transition flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                                <div class="text-6xl mb-3">🎟️</div>
                                <p class="text-lg font-medium">Belum ada voucher</p>
                                <p class="text-sm mt-1">Buat voucher pertama menggunakan form di atas</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function(e) {
            const query = e.target.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
            });
        });
    </script>

    <style>
        .glass {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .glass-input {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            transition: all 0.2s ease;
        }
        .glass-input:focus {
            background: rgba(255,255,255,0.95);
        }
    </style>
</x-app-layout>
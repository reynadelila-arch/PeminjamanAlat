<x-app-layout>
  
    {{-- STATISTIK PEMBAYARAN --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <!-- ... (kode statistik tetap sama) ... -->
    </div>

    {{-- TABLE PEMBAYARAN --}}
    <div class="glass">
        <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-slate-800">
                Daftar Transaksi Pembayaran
            </h3>
            
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <input type="text" id="searchInput"
                           placeholder="Cari peminjam..."
                           class="glass-input bg-white/50 border border-slate-200 rounded-lg pl-10 pr-4 py-2 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400 shadow-sm w-64">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="p-6">
            {{-- FILTER STATUS --}}
            <div class="flex flex-wrap gap-2 mb-6">
                <a href="{{ route('payments.index') }}" 
                   class="px-3 py-1.5 rounded-lg text-sm font-medium {{ !request('status') ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua
                </a>
                <a href="{{ route('payments.index') }}?status=paid" 
                   class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('status') == 'paid' ? 'bg-green-100 text-green-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Lunas
                </a>
                <a href="{{ route('payments.index') }}?status=pending" 
                   class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('status') == 'pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Menunggu
                </a>
                <a href="{{ route('payments.index') }}?status=failed" 
                   class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('status') == 'failed' ? 'bg-red-100 text-red-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Gagal
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if($payments->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-slate-500 bg-white/50">
                            <tr>
                                <th class="px-6 py-3 text-left">Peminjam</th>
                                <th class="px-6 py-3 text-left">Alat</th>
                                <th class="px-6 py-3 text-left">Total</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($payments as $payment)
                            <tr class="hover:bg-white/40 transition">
                                {{-- Peminjam --}}
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-800">{{ $payment->rental->user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $payment->rental->user->email }}</div>
                                </td>
                                
                                {{-- Alat --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-slate-100 to-slate-200 rounded-md flex items-center justify-center mr-3">
                                            <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-slate-800">{{ $payment->rental->tool->name }}</div>
                                            <div class="text-xs text-slate-500">{{ $payment->rental->tool->code }}</div>
                                            <div class="text-xs text-slate-400">x{{ $payment->rental->quantity }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                {{-- Total --}}
                                <td class="px-6 py-4">
                                    <span class="font-medium text-slate-800">
                                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    </span>
                                    @if($payment->rental->rent_type === 'sewa')
                                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-600">
                                            Sewa
                                        </span>
                                    @else
                                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-600">
                                            Gratis
                                        </span>
                                    @endif
                                </td>
                                
                                {{-- Status --}}
                                <td class="px-6 py-4">
                                    @php
                                        // Menangani berbagai kemungkinan nilai status
                                        $status = strtolower($payment->status);
                                        $statusConfig = [
                                            'paid' => ['bg-green-100 text-green-600', '✅ Lunas'],
                                            'lunas' => ['bg-green-100 text-green-600', '✅ Lunas'],
                                            'success' => ['bg-green-100 text-green-600', '✅ Lunas'],
                                            'pending' => ['bg-yellow-100 text-yellow-600', '⏳ Menunggu'],
                                            'unpaid' => ['bg-yellow-100 text-yellow-600', '⏳ Menunggu'],
                                            'menunggu' => ['bg-yellow-100 text-yellow-600', '⏳ Menunggu'],
                                            'failed' => ['bg-red-100 text-red-600', '❌ Gagal'],
                                            'gagal' => ['bg-red-100 text-red-600', '❌ Gagal'],
                                            'expired' => ['bg-slate-100 text-slate-600', '⌛ Kadaluarsa'],
                                        ];
                                        
                                        // Cari status yang cocok
                                        $statusClass = 'bg-slate-100 text-slate-600';
                                        $statusText = ucfirst($payment->status);
                                        
                                        foreach($statusConfig as $key => $config) {
                                            if($status == $key) {
                                                $statusClass = $config[0];
                                                $statusText = $config[1];
                                                break;
                                            }
                                        }
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $statusClass }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                
                                {{-- Tanggal --}}
                                <td class="px-6 py-4">
                                    <div class="text-sm text-slate-800">{{ $payment->created_at->format('d/m/Y') }}</div>
                                    <div class="text-xs text-slate-500">{{ $payment->created_at->format('H:i') }}</div>
                                </td>
                                
                                {{-- Aksi --}}
                                <td class="px-6 py-4">
                                    <div class="flex space-x-2">
                                        {{-- TOMBOL BAYAR - Untuk status unpaid/pending/menunggu --}}
                                        @if(in_array(strtolower($payment->status), ['pending', 'unpaid', 'menunggu']))
                                            <a href="{{ route('payments.createForRental', $payment->rental) }}" 
                                               class="px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded hover:bg-green-700 flex items-center transition-colors">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Bayar
                                            </a>
                                        @endif

                                        {{-- TOMBOL HAPUS - Hanya untuk admin dan status yang memungkinkan --}}
                                        @if(auth()->user()->isAdmin() && !in_array(strtolower($payment->status), ['paid', 'lunas', 'success']))
                                            <form method="POST"
                                                  action="{{ route('payments.destroy', $payment) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus pembayaran ini?')"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 flex items-center transition-colors">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                        {{-- STATUS SELESAI - Untuk yang sudah lunas --}}
                                        @if(in_array(strtolower($payment->status), ['paid', 'lunas', 'success']))
                                            <span class="px-3 py-1.5 bg-gray-100 text-gray-600 text-xs font-medium rounded flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Lunas
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-slate-900">Belum ada transaksi pembayaran</h3>
                                    <p class="mt-1 text-sm text-slate-500">Transaksi pembayaran akan muncul ketika ada peminjaman alat.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- PAGINATION --}}
                @if(method_exists($payments, 'links'))
                    <div class="mt-6">
                        {{ $payments->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

{{-- SEARCH SCRIPT --}}
<script>
    document.getElementById('searchInput')?.addEventListener('input', e => {
        const q = e.target.value.toLowerCase()
        document.querySelectorAll('tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none'
        })
    })
</script>

<style>
    .glass {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
    
    .glass-input {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
    }
    
    .glass-input:focus {
        background: rgba(255, 255, 255, 0.95);
    }
</style>
</x-app-layout>
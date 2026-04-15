<x-app-layout>
    <div class="py-8 px-6">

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

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="glass p-6 border-l-4 border-blue-400">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Total Request</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $requests->count() }}</p>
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
                        <p class="text-sm text-slate-500">Menunggu</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $requests->where('status','pending')->count() }}</p>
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
                        <p class="text-sm text-slate-500">Disetujui</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $requests->where('status','approved')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-red-400">
                <div class="flex items-center">
                    <div class="p-3 bg-red-100 rounded-lg">
                        <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Ditolak</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $requests->where('status','rejected')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="glass">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-slate-800">Daftar Request Admin</h3>
                <div class="relative">
                    <input type="text" id="searchInput"
                           placeholder="Cari user atau alasan..."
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
                            <th class="px-6 py-3 text-left">User</th>
                            <th class="px-6 py-3 text-left">Email</th>
                            <th class="px-6 py-3 text-left">Alasan</th>
                            <th class="px-6 py-3 text-left">Tanggal</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($requests as $req)
                        <tr class="hover:bg-white/40 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-gradient-to-br from-purple-100 to-indigo-200 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-purple-600 font-bold text-lg">
                                            {{ strtoupper(substr($req->user->name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div class="ml-3">
                                        <div class="font-medium text-slate-800">{{ $req->user->name }}</div>
                                        <div class="text-xs text-slate-500">ID: #{{ $req->user->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-slate-700">{{ $req->user->email }}</div>
                                <div class="text-xs text-slate-500">{{ ucfirst($req->user->role) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-slate-600 max-w-xs text-sm">{{ $req->reason ?: '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-slate-700">{{ $req->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs text-slate-500">{{ $req->created_at->format('H:i') }} WIB</div>
                                <div class="text-xs text-slate-400">{{ $req->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($req->status === 'pending')
                                    <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">⏳ Menunggu</span>
                                @elseif($req->status === 'approved')
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">✅ Disetujui</span>
                                @else
                                    <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">❌ Ditolak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($req->status === 'pending')
                                    <div class="flex gap-2">
                                        <form action="{{ route('superadmin.admin-requests.approve', $req->id) }}" method="POST"
                                              onsubmit="return confirm('Setujui {{ $req->user->name }} menjadi admin?')">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-medium rounded-lg transition flex items-center gap-1 shadow-sm">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('superadmin.admin-requests.reject', $req->id) }}" method="POST"
                                              onsubmit="return confirm('Tolak request {{ $req->user->name }}?')">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-xs font-medium rounded-lg transition flex items-center gap-1 shadow-sm">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                                <div class="text-6xl mb-3">📭</div>
                                <p class="text-lg font-medium">Belum ada request admin</p>
                                <p class="text-sm mt-1">Akan muncul ketika user mengajukan request</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- INFO --}}
        <div class="mt-6 glass p-4 border-l-4 border-blue-400">
            <div class="flex items-start gap-3">
                <span class="text-blue-500 text-xl">ℹ️</span>
                <div>
                    <h4 class="font-semibold text-blue-800">Informasi</h4>
                    <p class="text-sm text-blue-600 mt-1">
                        • Request berstatus <strong>Menunggu</strong> sampai di-approve atau reject<br>
                        • Setelah di-approve, user langsung memiliki role <strong>Admin</strong><br>
                        • User bisa mengajukan ulang jika request sebelumnya ditolak
                    </p>
                </div>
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
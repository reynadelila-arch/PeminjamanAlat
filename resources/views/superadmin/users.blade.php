<x-app-layout>
    
        {{-- STATISTIK USER --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="glass p-6 border-l-4 border-blue-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Total Users</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $users->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-green-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Super Admin</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $users->where('role', 'super_admin')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-yellow-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Admin</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $users->where('role', 'admin')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="glass p-6 border-l-4 border-purple-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">User Biasa</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $users->where('role', 'user')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE USERS --}}
        <div class="glass">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-slate-800">
                    Daftar Pengguna Aktif
                </h3>
                
                <div class="flex items-center space-x-4">
                    {{-- Hapus pengecekan route yang tidak ada --}}
                    <a href="{{ route('users.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Tambah User
                    </a>
                    
                    <div class="relative">
                        <input type="text" id="searchInput"
                               placeholder="Cari nama atau email..."
                               class="glass-input bg-white/50 border border-slate-200 rounded-lg pl-10 pr-4 py-2 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-400 shadow-sm w-64">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="m-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="m-4 p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if($users->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-slate-500 bg-white/50">
                            <tr>
                                <th class="px-6 py-3 text-left">User</th>
                                <th class="px-6 py-3 text-left">Email</th>
                                <th class="px-6 py-3 text-left">Role</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Bergabung</th>
                                <th class="px-6 py-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach($users as $user)
                            <tr class="hover:bg-white/40 transition">
                                {{-- User --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-slate-100 to-slate-200 rounded-full flex items-center justify-center">
                                            @if($user->avatar)
                                                <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="h-10 w-10 rounded-full object-cover">
                                            @else
                                                <span class="text-lg font-semibold text-slate-600">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-slate-800">{{ $user->name }}</div>
                                            <div class="text-xs text-slate-500">ID: #{{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                {{-- Email --}}
                                <td class="px-6 py-4">
                                    <div class="text-sm text-slate-700">{{ $user->email }}</div>
                                    @if($user->email_verified_at)
                                        <div class="text-xs text-green-600 mt-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Terverifikasi
                                        </div>
                                    @else
                                        <div class="text-xs text-yellow-600 mt-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Belum Verifikasi
                                        </div>
                                    @endif
                                </td>
                                
                                {{-- Role --}}
                                <td class="px-6 py-4">
                                    @php
                                        $roleConfig = [
                                            'super_admin' => ['bg-green-100 text-green-800', '👑 Super Admin'],
                                            'admin' => ['bg-yellow-100 text-yellow-800', '⚡ Admin'],
                                            'user' => ['bg-purple-100 text-purple-800', '👤 User'],
                                        ];
                                        [$roleClass, $roleText] = $roleConfig[$user->role] ?? ['bg-slate-100 text-slate-800', ucfirst($user->role)];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $roleClass }}">
                                        {{ $roleText }}
                                    </span>
                                </td>
                                
                                {{-- Status --}}
                                <td class="px-6 py-4">
                                    @if($user->is_active ?? true)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <span class="w-1.5 h-1.5 bg-green-600 rounded-full mr-1.5"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                            <span class="w-1.5 h-1.5 bg-slate-600 rounded-full mr-1.5"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                
                                {{-- Bergabung --}}
                                <td class="px-6 py-4">
                                    <div class="text-sm text-slate-700">
                                        {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ \Carbon\Carbon::parse($user->created_at)->diffForHumans() }}
                                    </div>
                                </td>
                                
                                {{-- Aksi --}}
                                <td class="px-6 py-4">
                                    <div class="flex flex-col space-y-2 min-w-[140px]">
                                        <!-- DETAIL / LIHAT -->
                                        <a href="{{ route('users.show', $user->id) }}" 
                                           class="px-3 py-1.5 bg-slate-700 text-white text-xs font-medium rounded hover:bg-slate-800 flex items-center justify-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Detail
                                        </a>
                                        
                                        {{-- JADIKAN ADMIN (hanya untuk user biasa) --}}
                                        @if($user->role === 'user')
                                            <form action="{{ route('superadmin.makeAdmin', $user->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        onclick="return confirm('Jadikan {{ $user->name }} sebagai Admin?')"
                                                        class="w-full px-3 py-1.5 bg-yellow-600 text-white text-xs font-medium rounded hover:bg-yellow-700 flex items-center justify-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                    </svg>
                                                    Jadikan Admin
                                                </button>
                                            </form>
                                        @endif

                                        {{-- TURUNKAN JABATAN (untuk admin) --}}
                                        @if($user->role === 'admin')
                                            <form action="{{ route('superadmin.makeUser', $user->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        onclick="return confirm('Turunkan {{ $user->name }} menjadi User biasa?')"
                                                        class="w-full px-3 py-1.5 bg-orange-600 text-white text-xs font-medium rounded hover:bg-orange-700 flex items-center justify-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Turunkan Jabatan
                                                </button>
                                            </form>
                                        @endif
                                        
                                        {{-- EDIT USER --}}
                                        <a href="{{ route('users.edit', $user->id) }}" 
                                           class="px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 flex items-center justify-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        
                                        {{-- HAPUS USER (kecuali diri sendiri) --}}
                                        @if($user->id !== Auth::id())
                                            <form action="{{ route('superadmin.deleteUser', $user->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        onclick="return confirm('Hapus user {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')"
                                                        class="w-full px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 flex items-center justify-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    {{-- PAGINATION --}}
                    @if(method_exists($users, 'links'))
                        <div class="px-6 py-4 border-t border-slate-200">
                            {{ $users->links() }}
                        </div>
                    @endif
                </div>
            @else
                {{-- EMPTY STATE --}}
                <div class="text-center py-16 px-6">
                    <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-slate-900">Belum ada pengguna</h3>
                    <p class="mt-2 text-sm text-slate-500 max-w-md mx-auto">
                        Belum ada data pengguna yang terdaftar dalam sistem.
                    </p>
                    <a href="{{ route('users.create') }}" 
                       class="inline-flex items-center mt-6 px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Tambah User Baru
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- SEARCH SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('keyup', function(e) {
                    const query = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const text = row.innerText.toLowerCase();
                        row.style.display = text.includes(query) ? '' : 'none';
                    });
                });
            }
        });
    </script>

    {{-- STYLES --}}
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
            transition: all 0.2s ease;
        }
        
        .glass-input:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: #94a3b8;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }
    </style>
</x-app-layout>
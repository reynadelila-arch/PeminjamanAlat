<x-app-layout>
  
        
        <!-- STATISTIK FOTO -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="glass p-6 border-l-4 border-blue-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Total Foto</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $allPhotos->count() }}</p>
                    </div>
                </div>
            </div>
            
            <div class="glass p-6 border-l-4 border-red-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-red-100 rounded-lg">
                            <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Foto Sebelum</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $allPhotos->where('type', 'before')->count() }}</p>
                    </div>
                </div>
            </div>
            
            <div class="glass p-6 border-l-4 border-green-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Foto Sesudah</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $allPhotos->where('type', 'after')->count() }}</p>
                    </div>
                </div>
            </div>
            
            <div class="glass p-6 border-l-4 border-purple-400">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-slate-500">Peminjaman</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $rentals->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- LIST PEMINJAMAN DENGAN FOTO -->
        <div class="glass">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-slate-800">
                    Data Foto Peminjaman Alat
                </h3>
                
                {{-- TOMBOL UPLOAD HANYA UNTUK USER BIASA --}}
                @if(!Auth::user()->isAdmin())
                <a href="{{ route('tool_photo.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Upload Foto Baru
                </a>
                @endif
            </div>

            <div class="p-6">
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

                @if($rentals->isEmpty())
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-slate-900">Belum ada data foto</h3>
                        <p class="mt-1 text-sm text-slate-500">Mulai dengan mengupload foto kondisi alat.</p>
                        @if(!Auth::user()->isAdmin())
                        <a href="{{ route('tool_photo.create') }}"
                           class="inline-flex items-center mt-4 px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            Upload Foto Pertama
                        </a>
                        @endif
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-slate-500 bg-white/50">
                                <tr>
                                    <th class="px-6 py-3 text-left">Peminjaman</th>
                                    <th class="px-6 py-3 text-left text-center">Foto Sebelum</th>
                                    <th class="px-6 py-3 text-left text-center">Foto Sesudah</th>
                                    <th class="px-6 py-3 text-left text-center">Total Foto</th>
                                    <th class="px-6 py-3 text-left">Status Foto</th>
                                    <th class="px-6 py-3 text-left">Status Peminjaman</th>
                                    <th class="px-6 py-3 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach($rentals as $rental)
                                    @php
                                        $beforePhotos = $rental->toolPhotos->where('type', 'before');
                                        $afterPhotos = $rental->toolPhotos->where('type', 'after');
                                        $totalPhotos = $beforePhotos->count() + $afterPhotos->count();
                                    @endphp
                                    
                                    <tr class="hover:bg-white/40 transition">
                                        <!-- PEMINJAMAN -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-slate-100 to-slate-200 rounded-md flex items-center justify-center mr-3">
                                                    <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-slate-800">{{ $rental->tool->name ?? 'Alat' }}</div>
                                                    <div class="text-xs text-slate-500">ID: #{{ $rental->id }} • Qty: {{ $rental->quantity }}</div>
                                                    <div class="text-xs text-slate-400">{{ $rental->user->name ?? 'User' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- FOTO SEBELUM -->
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex flex-col items-center">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $beforePhotos->count() > 0 ? 'bg-red-100 text-red-600' : 'bg-slate-100 text-slate-600' }}">
                                                    {{ $beforePhotos->count() }} foto
                                                </span>
                                                @if($beforePhotos->count() > 0)
                                                    <p class="text-xs text-slate-500 mt-1">Sudah diupload</p>
                                                @else
                                                    <p class="text-xs text-slate-500 mt-1">Belum ada</p>
                                                @endif
                                            </div>
                                        </td>
                                        
                                        <!-- FOTO SESUDAH -->
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex flex-col items-center">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $afterPhotos->count() > 0 ? 'bg-green-100 text-green-600' : 'bg-slate-100 text-slate-600' }}">
                                                    {{ $afterPhotos->count() }} foto
                                                </span>
                                                @if($afterPhotos->count() > 0)
                                                    <p class="text-xs text-slate-500 mt-1">Sudah diupload</p>
                                                @else
                                                    <p class="text-xs text-slate-500 mt-1">Belum ada</p>
                                                @endif
                                            </div>
                                        </td>
                                        
                                        <!-- TOTAL FOTO -->
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex flex-col items-center">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $totalPhotos > 0 ? 'bg-blue-100 text-blue-600' : 'bg-slate-100 text-slate-600' }}">
                                                    {{ $totalPhotos }} foto
                                                </span>
                                                <p class="text-xs text-slate-500 mt-1">Total</p>
                                            </div>
                                        </td>
                                        
                                        <!-- STATUS FOTO -->
                                        <td class="px-6 py-4">
                                            @if($beforePhotos->count() > 0 && $afterPhotos->count() > 0)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-600">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Lengkap
                                                </span>
                                                <p class="text-xs text-slate-500 mt-1">Foto sebelum & sesudah</p>
                                            @elseif($beforePhotos->count() > 0)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-600">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Menunggu Sesudah
                                                </span>
                                                <p class="text-xs text-slate-500 mt-1">Butuh foto sesudah</p>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    Belum Dimulai
                                                </span>
                                                <p class="text-xs text-slate-500 mt-1">Belum ada foto</p>
                                            @endif
                                        </td>
                                        
                                        <!-- STATUS PEMINJAMAN -->
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $rental->status === 'active' ? 'bg-yellow-100 text-yellow-600' : ($rental->status === 'returned' ? 'bg-green-100 text-green-600' : 'bg-slate-100 text-slate-600') }}">
                                                {{ ucfirst($rental->status) }}
                                            </span>
                                            <p class="text-xs text-slate-500 mt-1">
                                                {{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }} - 
                                                {{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}
                                            </p>
                                        </td>
                                        
                                        <!-- AKSI -->
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col space-y-2">
                                                <!-- LIHAT DETAIL -->
                                                <a href="{{ route('tool_photo.show', $rental->id) }}"
                                                   class="px-3 py-1.5 bg-slate-700 text-white text-xs font-medium rounded hover:bg-slate-800 flex items-center justify-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Lihat Detail
                                                </a>
                                                
                                                {{-- UPLOAD BUTTONS - HANYA UNTUK USER BIASA --}}
                                                @if(!Auth::user()->isAdmin())
                                                    @if($rental->approval_status === 'approved')
                                                        @if($beforePhotos->count() == 0)
                                                            <a href="{{ route('tool_photo.create', ['rental_id' => $rental->id, 'type' => 'before']) }}"
                                                               class="px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 flex items-center justify-center">
                                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                                </svg>
                                                                Upload Sebelum
                                                            </a>
                                                        @endif
                                                        @if($beforePhotos->count() > 0 && $afterPhotos->count() == 0)
                                                            <a href="{{ route('tool_photo.create', ['rental_id' => $rental->id, 'type' => 'after']) }}"
                                                               class="px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded hover:bg-green-700 flex items-center justify-center">
                                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                                                                </svg>
                                                                Upload Sesudah
                                                            </a>
                                                        @endif
                                                        @if($totalPhotos > 0)
                                                            <a href="{{ route('tool_photo.create', ['rental_id' => $rental->id]) }}"
                                                               class="px-3 py-1.5 bg-purple-600 text-white text-xs font-medium rounded hover:bg-purple-700 flex items-center justify-center">
                                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                                </svg>
                                                                Tambah Foto
                                                            </a>
                                                        @endif
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal untuk preview gambar -->
    <div id="imageModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black bg-opacity-75">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-hidden">
                <div class="flex justify-between items-center px-6 py-4 border-b bg-slate-50">
                    <h3 class="text-lg font-medium text-slate-900" id="modalTitle"></h3>
                    <button onclick="closeModal()" 
                            class="text-slate-400 hover:text-slate-500 p-2 rounded-full hover:bg-slate-100">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto max-h-[70vh]">
                    <div class="flex justify-center">
                        <img id="modalImage" src="" alt="Preview" class="max-w-full h-auto rounded-lg shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>

    <script>
        function openModal(imageSrc, title = 'Preview Foto') {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('imageModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function deletePhoto(url) {
            if (confirm('Hapus foto ini?')) {
                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Gagal menghapus foto');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Close modal when clicking outside
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target.id === 'imageModal') {
                closeModal();
            }
        });
    </script>
</x-app-layout>
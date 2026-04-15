<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    📷 Detail Foto Peminjaman #{{ $rental->id }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $rental->tool->name }} - {{ $rental->user->name }}
                </p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('tool_photo.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg text-sm font-semibold transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Gallery
                </a>
                <a href="{{ route('tool_photo.create', ['rental_id' => $rental->id]) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    Tambah Foto
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Info Rental -->
            <div class="mb-6 bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">📋 Informasi Peminjaman</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Alat</label>
                        <p class="text-gray-900 font-medium">{{ $rental->tool->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Peminjam</label>
                        <p class="text-gray-900">{{ $rental->user->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Status</label>
                        <span class="px-2 py-1 text-xs rounded-full {{ $rental->status === 'active' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                            {{ ucfirst($rental->status) }}
                        </span>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Jumlah</label>
                        <p class="text-gray-900">{{ $rental->quantity }} unit</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Periode</label>
                        <p class="text-gray-900">
                            {{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }} - 
                            {{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Total Foto</label>
                        <p class="text-gray-900">{{ $beforePhotos->count() + $afterPhotos->count() }} foto</p>
                    </div>
                </div>
            </div>

            <!-- Foto Sebelum -->
            <div class="mb-8 bg-white p-6 rounded-lg shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        🔴 Foto Sebelum Dipinjam
                        <span class="text-sm font-normal text-gray-500">({{ $beforePhotos->count() }} foto)</span>
                    </h3>
                    @if($beforePhotos->count() == 0)
                        <a href="{{ route('tool_photo.create', ['rental_id' => $rental->id, 'type' => 'before']) }}"
                           class="px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700">
                            Upload Foto Sebelum
                        </a>
                    @endif
                </div>
                
                @if($beforePhotos->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($beforePhotos as $photo)
                        <div class="relative group">
                            <img src="{{ asset('storage/' . $photo->photo) }}" 
                                 alt="Foto sebelum"
                                 class="w-full h-48 object-cover rounded-lg border border-gray-200 cursor-pointer hover:opacity-90"
                                 onclick="openModal('{{ asset('storage/' . $photo->photo) }}', '{{ $rental->tool->name }} - Sebelum')">
                            
                            <!-- Hapus Button -->
                            <button onclick="deletePhoto('{{ route('tool_photo.destroy', $photo->id) }}')"
                                    class="absolute top-2 right-2 bg-red-500 text-white p-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200 shadow-lg"
                                    title="Hapus foto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            
                            <!-- Info -->
                            <div class="mt-2">
                                <p class="text-xs text-gray-500 truncate">
                                    {{ $photo->description ?: 'Tanpa deskripsi' }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $photo->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">Belum ada foto kondisi awal</p>
                        <p class="text-xs text-gray-400 mt-1">Foto sebelum alat dipinjam</p>
                    </div>
                @endif
            </div>

            <!-- Foto Sesudah -->
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        🟢 Foto Sesudah Dikembalikan
                        <span class="text-sm font-normal text-gray-500">({{ $afterPhotos->count() }} foto)</span>
                    </h3>
                    @if($afterPhotos->count() == 0 && $beforePhotos->count() > 0)
                        <a href="{{ route('tool_photo.create', ['rental_id' => $rental->id, 'type' => 'after']) }}"
                           class="px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded hover:bg-green-700">
                            Upload Foto Sesudah
                        </a>
                    @endif
                </div>
                
                @if($afterPhotos->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($afterPhotos as $photo)
                        <div class="relative group">
                            <img src="{{ asset('storage/' . $photo->photo) }}" 
                                 alt="Foto sesudah"
                                 class="w-full h-48 object-cover rounded-lg border border-gray-200 cursor-pointer hover:opacity-90"
                                 onclick="openModal('{{ asset('storage/' . $photo->photo) }}', '{{ $rental->tool->name }} - Sesudah')">
                            
                            <!-- Hapus Button -->
                            <button onclick="deletePhoto('{{ route('tool_photo.destroy', $photo->id) }}')"
                                    class="absolute top-2 right-2 bg-red-500 text-white p-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200 shadow-lg"
                                    title="Hapus foto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            
                            <!-- Info -->
                            <div class="mt-2">
                                <p class="text-xs text-gray-500 truncate">
                                    {{ $photo->description ?: 'Tanpa deskripsi' }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $photo->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">Belum ada foto kondisi akhir</p>
                        <p class="text-xs text-gray-400 mt-1">Foto setelah alat dikembalikan</p>
                        @if($beforePhotos->count() > 0)
                            <a href="{{ route('tool_photo.create', ['rental_id' => $rental->id, 'type' => 'after']) }}"
                               class="mt-4 inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium">
                                Upload Foto Sesudah
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Summary -->
            <div class="mt-6 bg-gray-50 p-4 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $beforePhotos->count() }}</div>
                        <div class="text-sm text-gray-600">Foto Sebelum</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $afterPhotos->count() }}</div>
                        <div class="text-sm text-gray-600">Foto Sesudah</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-purple-600">{{ $beforePhotos->count() + $afterPhotos->count() }}</div>
                        <div class="text-sm text-gray-600">Total Foto</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk preview gambar -->
    <div id="imageModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black bg-opacity-75">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-hidden">
                <div class="flex justify-between items-center px-6 py-4 border-b bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900" id="modalTitle"></h3>
                    <button onclick="closeModal()" 
                            class="text-gray-400 hover:text-gray-500 p-2 rounded-full hover:bg-gray-100">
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
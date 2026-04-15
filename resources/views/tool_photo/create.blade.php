<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    📸 Upload Foto Kondisi Alat
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $type == 'before' ? 'Foto sebelum dipinjam' : 'Foto sesudah dikembalikan' }}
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
                <a href="{{ route('rentals.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Ke Peminjaman
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <!-- INFO RENTAL -->
            <div class="mb-6 bg-white p-6 rounded-lg shadow border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">📋 Informasi Peminjaman</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Alat</label>
                        <p class="text-gray-900 font-medium">{{ $rental->tool->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Peminjam</label>
                        <p class="text-gray-900">{{ $rental->user->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Kode</label>
                        <p class="text-gray-900">{{ $rental->tool->code }}</p>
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
                        <label class="text-sm font-medium text-gray-500">Status</label>
                        <span class="px-2 py-1 text-xs rounded-full {{ $rental->status === 'active' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                            {{ ucfirst($rental->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- FORM UPLOAD -->
            <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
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

                <form action="{{ route('tool_photo.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-6">
                    @csrf

                    <!-- Hidden Fields -->
                    <input type="hidden" name="rental_id" value="{{ $rental->id }}">
                    <input type="hidden" name="type" value="{{ $type }}">

                    <!-- Info Type -->
                    <div class="p-4 rounded-lg {{ $type == 'before' ? 'bg-blue-50 border border-blue-200' : 'bg-green-50 border border-green-200' }}">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                @if($type == 'before')
                                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                @else
                                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @endif
                            </div>
                            <div class="ml-3">
                                <h4 class="text-lg font-semibold {{ $type == 'before' ? 'text-blue-800' : 'text-green-800' }}">
                                    {{ $type == 'before' ? '📸 Upload Foto SEBELUM Dipinjam' : '📸 Upload Foto SESUDAH Dikembalikan' }}
                                </h4>
                                <p class="text-sm {{ $type == 'before' ? 'text-blue-600' : 'text-green-600' }} mt-1">
                                    {{ $type == 'before' 
                                        ? 'Foto kondisi alat sebelum digunakan oleh peminjam. Pastikan foto jelas dan menampilkan kondisi asli.' 
                                        : 'Foto kondisi alat setelah digunakan dan dikembalikan oleh peminjam. Berguna untuk perbandingan.' 
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Foto Section -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Upload Foto *
                            <span class="text-xs text-gray-500 ml-1">(Maks 2MB per foto, format: JPG, PNG)</span>
                        </label>

                        <div id="photoWrapper" class="space-y-3">
                            <!-- First Input -->
                            <div class="relative">
                                <input type="file"
                                       name="photo[]"
                                       required
                                       accept="image/jpeg,image/png,image/jpg"
                                       onchange="previewImages()"
                                       class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 focus:border-blue-500 focus:ring-blue-500 transition duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                        </div>

                        <!-- Add More Button -->
                        <button type="button"
                                onclick="addPhotoInput()"
                                class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Tambah File Lain
                        </button>

                        <p class="text-xs text-gray-500 mt-2">
                            📌 Bisa upload lebih dari 1 foto untuk dokumentasi yang lebih lengkap
                        </p>
                    </div>

                    <!-- Preview Images -->
                    <div id="imagePreview" 
                         class="hidden grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 p-4 border border-gray-200 rounded-lg bg-gray-50">
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi / Keterangan
                            <span class="text-xs text-gray-500 ml-1">(Opsional)</span>
                        </label>
                        <textarea name="description"
                                  rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                  placeholder="Contoh: layar tergores, casing retak, tombol rusak, dll."></textarea>
                    </div>

                    <!-- Important Note -->
                    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex">
                            <svg class="h-5 w-5 text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.928-.833-2.698 0L4.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            <div class="text-sm text-yellow-700">
                                <strong>Perhatian:</strong> 
                                @if($type == 'before')
                                    Foto ini akan digunakan sebagai referensi kondisi awal alat sebelum dipinjam.
                                @else
                                    Setelah upload foto ini, peminjaman akan berstatus "Menunggu Persetujuan Admin" untuk pengembalian.
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('tool_photo.index') }}"
                           class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition duration-200">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium shadow-sm hover:shadow transition duration-200 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            Upload Foto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        let photoCount = 1;
        const maxPhotos = 10;

        function addPhotoInput() {
            if (photoCount >= maxPhotos) {
                alert('Maksimal ' + maxPhotos + ' foto');
                return;
            }

            const wrapper = document.getElementById('photoWrapper');

            const div = document.createElement('div');
            div.className = 'relative flex items-center gap-2';

            const input = document.createElement('input');
            input.type = 'file';
            input.name = 'photo[]';
            input.accept = 'image/jpeg,image/png,image/jpg';
            input.className = 'flex-1 p-3 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 focus:border-blue-500 focus:ring-blue-500 transition duration-200';
            input.onchange = previewImages;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.innerHTML = '❌';
            removeBtn.className = 'px-2 py-1 text-red-600 hover:text-red-800 hover:bg-red-50 rounded';
            removeBtn.onclick = function() {
                div.remove();
                photoCount--;
                previewImages();
            };

            div.appendChild(input);
            div.appendChild(removeBtn);
            wrapper.appendChild(div);

            photoCount++;
        }

        function previewImages() {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            const inputs = document.querySelectorAll('input[name="photo[]"]');
            let hasFiles = false;

            inputs.forEach((input, index) => {
                if (input.files.length > 0) {
                    hasFiles = true;
                    const file = input.files[0];
                    const reader = new FileReader();

                    reader.onload = e => {
                        const div = document.createElement('div');
                        div.className = 'relative group';

                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'h-32 w-full object-cover rounded-lg border border-gray-200 shadow-sm';
                        
                        const badge = document.createElement('div');
                        badge.className = 'absolute top-2 left-2 bg-black/50 text-white text-xs px-2 py-1 rounded';
                        badge.textContent = 'Foto ' + (index + 1);
                        
                        div.appendChild(img);
                        div.appendChild(badge);
                        preview.appendChild(div);
                    };

                    reader.readAsDataURL(file);
                }
            });

            if (hasFiles) {
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
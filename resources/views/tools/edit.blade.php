<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Alat
        </h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto bg-white shadow rounded">
        <form method="POST"
              action="{{ route('tools.update', $tool) }}"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label class="block mb-1 font-medium">Nama Alat</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $tool->name) }}"
                       class="w-full border rounded p-2"
                       required>
            </div>

            <!-- Kategori -->
            <div>
                <label class="block mb-1 font-medium">Kategori</label>
                <select name="category_id"
                        class="w-full border rounded p-2"
                        required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $tool->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Kondisi -->
            <div>
                <label class="block mb-1 font-medium">Kondisi</label>
                <select name="condition"
                        class="w-full border rounded p-2"
                        required>
                    <option value="baik"
                        {{ old('condition', $tool->condition) == 'baik' ? 'selected' : '' }}>
                        Baik
                    </option>
                    <option value="rusak_ringan"
                        {{ old('condition', $tool->condition) == 'rusak_ringan' ? 'selected' : '' }}>
                        Rusak Ringan
                    </option>
                    <option value="rusak"
                        {{ old('condition', $tool->condition) == 'rusak' ? 'selected' : '' }}>
                        Rusak
                    </option>
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block mb-1 font-medium">Status</label>
                <select name="status"
                        class="w-full border rounded p-2"
                        required>
                    <option value="available"
                        {{ old('status', $tool->status) == 'available' ? 'selected' : '' }}>
                        Available
                    </option>
                    <option value="borrowed"
                        {{ old('status', $tool->status) == 'borrowed' ? 'selected' : '' }}>
                        Borrowed
                    </option>
                    <option value="late"
                        {{ old('status', $tool->status) == 'late' ? 'selected' : '' }}>
                        Late
                    </option>
                    <option value="maintenance"
                        {{ old('status', $tool->status) == 'maintenance' ? 'selected' : '' }}>
                        Maintenance
                    </option>
                </select>

                <p class="text-xs text-gray-500 mt-1">
                    * Maintenance / Borrowed / Late tidak bisa dipinjam
                </p>
            </div>

            <!-- Stok Total -->
            <div>
                <label class="block mb-1 font-medium">Stok Total</label>
                <input type="number"
                       name="stock_total"
                       min="1"
                       value="{{ old('stock_total', $tool->stock_total) }}"
                       class="w-full border rounded p-2"
                       required>
            </div>

            <!-- Stok Tersedia -->
            <div>
                <label class="block mb-1 font-medium">Stok Tersedia</label>
                <input type="number"
                       name="stock_available"
                       min="0"
                       value="{{ old('stock_available', $tool->stock_available) }}"
                       class="w-full border rounded p-2"
                       required>
            </div>

            <!-- Harga -->
            <div>
                <label class="block mb-1 font-medium">Harga Sewa / Hari (Rp)</label>
                <input type="number"
                       name="rental_price"
                       min="0"
                       value="{{ old('rental_price', $tool->rental_price) }}"
                       class="w-full border rounded p-2">
            </div>

            <!-- Foto -->
            <div>
                <label class="block mb-1 font-medium">Foto Alat</label>

                @if($tool->photo)
                    <img src="{{ asset('storage/'.$tool->photo) }}"
                         class="h-32 mb-2 rounded">
                @endif

                <input type="file"
                       name="photo"
                       class="w-full border rounded p-2">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description"
                          class="w-full border rounded p-2"
                          rows="3">{{ old('description', $tool->description) }}</textarea>
            </div>

            <!-- BUTTON -->
            <div class="flex gap-3">
                <x-primary-button class="flex-1 justify-center">
                    Simpan Perubahan
                </x-primary-button>

                <a href="{{ route('tools.index') }}"
                   class="flex-1 text-center border py-2 rounded hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Alat
        </h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto bg-white shadow rounded">
        <form method="POST"
              action="{{ route('tools.store') }}"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf

            <!-- Nama -->
            <div>
                <label class="block mb-1 font-medium">Nama Alat</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       class="w-full border rounded p-2"
                       required>
            </div>

            <!-- Kategori -->
            <div>
                <label class="block mb-1 font-medium">Kategori</label>
                <select name="category_id"
                        class="w-full border rounded p-2"
                        required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Kondisi -->
            <div>
                <label class="block mb-1 font-medium">Kondisi Alat</label>
                <select name="condition"
                        class="w-full border rounded p-2"
                        required>
                    <option value="baik" {{ old('condition') == 'baik' ? 'selected' : '' }}>
                        Baik
                    </option>
                    <option value="rusak_ringan" {{ old('condition') == 'rusak_ringan' ? 'selected' : '' }}>
                        Rusak Ringan
                    </option>
                    <option value="rusak" {{ old('condition') == 'rusak' ? 'selected' : '' }}>
                        Rusak
                    </option>
                </select>
            </div>

            <!-- STATUS (SESUAI ENUM DATABASE) -->
            <div>
                <label class="block mb-1 font-medium">Status</label>
                <select name="status"
                        class="w-full border rounded p-2"
                        required>
                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>
                        Available
                    </option>
                    <option value="borrowed" {{ old('status') == 'borrowed' ? 'selected' : '' }}>
                        Borrowed
                    </option>
                    <option value="late" {{ old('status') == 'late' ? 'selected' : '' }}>
                        Late
                    </option>
                    <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>
                        Maintenance
                    </option>
                </select>

                <p class="text-xs text-gray-500 mt-1">
                    * Maintenance / Borrowed / Late tidak bisa dipinjam
                </p>
            </div>

            <!-- Stok -->
            <div>
                <label class="block mb-1 font-medium">Jumlah / Stok</label>
                <input type="number"
                       name="stock_total"
                       min="1"
                       value="{{ old('stock_total', 1) }}"
                       class="w-full border rounded p-2"
                       required>
            </div>

            <!-- Harga -->
            <div>
                <label class="block mb-1 font-medium">Harga Sewa / Hari (Rp)</label>
                <input type="number"
                       name="rental_price"
                       min="0"
                       value="{{ old('rental_price', 0) }}"
                       class="w-full border rounded p-2">
            </div>

            <!-- Foto -->
            <div>
                <label class="block mb-1 font-medium">Foto Alat</label>
                <input type="file"
                       name="photo"
                       class="w-full border rounded p-2">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description"
                          class="w-full border rounded p-2"
                          placeholder="Deskripsi alat">{{ old('description') }}</textarea>
            </div>

            <x-primary-button class="w-full justify-center">
                Simpan
            </x-primary-button>
        </form>
    </div>
</x-app-layout>

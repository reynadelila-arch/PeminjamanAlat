<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">
            ➕ Tambah Stok - {{ $tool->name }}
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto py-6">
        <div class="bg-white p-6 rounded-xl shadow">

            <p class="mb-2">Stock Total: <b>{{ $tool->stock_total }}</b></p>
            <p class="mb-4">Stock Available: <b>{{ $tool->stock_available }}</b></p>

            <form action="{{ route('tools.update-stok', $tool->id) }}" method="POST">
                @csrf

                <label class="block mb-2 font-medium">Jumlah Tambahan</label>
                <input type="number" name="jumlah"
                       min="1"
                       class="w-full border rounded-lg px-3 py-2 mb-4"
                       required>

                @error('jumlah')
                    <p class="text-red-500 text-sm mb-3">{{ $message }}</p>
                @enderror

                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        Simpan
                    </button>
                    <a href="{{ route('tools.index') }}"
                       class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Konfirmasi Pengembalian Alat</h2>
    </x-slot>

    <div class="p-6 max-w-3xl mx-auto bg-white shadow rounded">
        <form method="POST" 
              action="{{ route('rentals.processReturn', $rental) }}" 
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf

            {{-- Foto bukti pengembalian --}}
            <div>
                <label class="block font-medium">Foto Pengembalian</label>
                <input type="file" name="return_photo" class="mt-1 block w-full" required>
                @error('return_photo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Catatan kondisi alat --}}
            <div>
                <label class="block font-medium">Catatan Kondisi Alat (opsional)</label>
                <textarea name="condition_note" class="mt-1 block w-full border rounded p-2" rows="3">{{ old('condition_note') }}</textarea>
                @error('condition_note')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Konfirmasi Pengembalian
            </button>
        </form>
    </div>
</x-app-layout>

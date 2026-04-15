<x-app-layout>
    <x-slot name="header">Tambah Maintenance</x-slot>

    <div class="p-6 max-w-xl">
        <form method="POST" action="{{ route('maintenance.store') }}">
            @csrf

            <label>Alat</label>
            <select name="tool_id" class="w-full border p-2 mb-3">
                @foreach($tools as $tool)
                    <option value="{{ $tool->id }}">{{ $tool->name }}</option>
                @endforeach
            </select>

            <label>Deskripsi</label>
            <textarea name="description"
                      class="w-full border p-2 mb-3"></textarea>

            <label>Biaya</label>
            <input type="number" name="cost"
                   class="w-full border p-2 mb-3">

            <label>Tanggal Maintenance</label>
            <input type="date" name="maintenance_date"
                   class="w-full border p-2 mb-3">

            <label>Jadwal Berikutnya</label>
            <input type="date" name="next_schedule"
                   class="w-full border p-2 mb-4">

            <button class="bg-green-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>

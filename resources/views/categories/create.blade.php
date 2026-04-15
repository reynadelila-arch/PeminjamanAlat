<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tambah Kategori</h2>
    </x-slot>

    <form method="POST" action="{{ route('categories.store') }}" class="p-6">
        @csrf

        <x-text-input name="name" placeholder="Nama kategori" class="w-full mb-4" />
        <x-primary-button>Simpan</x-primary-button>
    </form>
</x-app-layout>

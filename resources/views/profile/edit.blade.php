<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ===== NOTIFIKASI: Data diri belum lengkap (redirect dari halaman peminjaman) ===== --}}
            @if(session('incomplete_profile'))
                <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-lg shadow-sm flex items-start gap-3">
                    <div class="flex-shrink-0 text-2xl">⚠️</div>
                    <div>
                        <p class="font-semibold text-red-800">Data Diri Belum Lengkap!</p>
                        <p class="text-sm text-red-700 mt-0.5">{{ session('incomplete_profile') }}</p>
                        <p class="text-xs text-red-500 mt-1">Silakan upload KTP/Kartu Pelajar dan Foto Diri di bawah ini, lalu klik <strong>Save</strong>.</p>
                    </div>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
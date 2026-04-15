<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="{{ route('users.show', $user->id) }}" 
                   class="inline-flex items-center px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Detail
                </a>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    ✏️ Edit User
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-10 px-6 max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white">
                <div class="flex items-center">
                    <div class="h-16 w-16 rounded-full bg-slate-200 flex items-center justify-center overflow-hidden">
                        @if($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            <span class="text-2xl font-bold text-slate-600">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        @endif
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-slate-800">{{ $user->name }}</h3>
                        <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-2 gap-6">
                    {{-- Nama --}}
                    <div class="col-span-2 md:col-span-1">
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $user->name) }}"
                               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent @error('name') border-red-500 @enderror"
                               required>
                        @error('name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-span-2 md:col-span-1">
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               value="{{ old('email', $user->email) }}"
                               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent @error('email') border-red-500 @enderror"
                               required>
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div class="col-span-2 md:col-span-1">
                        <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">
                            Nomor Telepon
                        </label>
                        <input type="text" 
                               name="phone" 
                               id="phone" 
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="081234567890"
                               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent">
                    </div>

                    {{-- Role --}}
                    <div class="col-span-2 md:col-span-1">
                        <label for="role" class="block text-sm font-medium text-slate-700 mb-2">
                            Role <span class="text-red-500">*</span>
                        </label>
                        <select name="role" 
                                id="role" 
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent"
                                {{ $user->isSuperAdmin() && $user->id !== Auth::id() ? 'disabled' : '' }}>
                            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>👤 User</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>⚡ Admin</option>
                            <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>👑 Super Admin</option>
                        </select>
                        @if($user->isSuperAdmin() && $user->id !== Auth::id())
                            <p class="mt-1 text-xs text-amber-600">Role Super Admin lain tidak dapat diubah</p>
                        @endif
                    </div>

                    {{-- Password --}}
                    <div class="col-span-2 md:col-span-1">
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                            Password Baru
                        </label>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent">
                        <p class="mt-1 text-xs text-slate-500">Kosongkan jika tidak ingin mengubah password</p>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="col-span-2 md:col-span-1">
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" 
                               name="password_confirmation" 
                               id="password_confirmation" 
                               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent">
                    </div>

                    {{-- Alamat --}}
                    <div class="col-span-2">
                        <label for="address" class="block text-sm font-medium text-slate-700 mb-2">
                            Alamat
                        </label>
                        <textarea name="address" 
                                  id="address" 
                                  rows="3"
                                  class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent"
                                  placeholder="Alamat lengkap">{{ old('address', $user->address) }}</textarea>
                    </div>

                    {{-- Avatar --}}
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Foto Profil
                        </label>
                        <div class="flex items-center space-x-6">
                            <div class="flex-shrink-0">
                                <div class="h-20 w-20 rounded-full bg-slate-100 flex items-center justify-center overflow-hidden border-2 border-slate-200">
                                    @if($user->avatar)
                                        <img src="{{ Storage::url($user->avatar) }}" alt="" class="h-full w-full object-cover" id="avatarPreview">
                                    @else
                                        <svg class="h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <label for="avatar" class="cursor-pointer bg-white py-2 px-4 border border-slate-300 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none">
                                        <span>Pilih Foto</span>
                                        <input type="file" id="avatar" name="avatar" class="hidden" accept="image/*">
                                    </label>
                                    @if($user->avatar)
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" name="remove_avatar" value="1" class="rounded border-slate-300 text-red-600 shadow-sm focus:ring-red-500">
                                            <span class="ml-2 text-sm text-slate-600">Hapus foto</span>
                                        </label>
                                    @endif
                                </div>
                                <p class="mt-2 text-xs text-slate-500">Format: JPG, PNG. Maksimal 2MB</p>
                            </div>
                        </div>
                    </div>

                    {{-- Status Options --}}
                    <div class="col-span-2 border-t border-slate-100 pt-6 mt-2">
                        <h4 class="text-sm font-medium text-slate-700 mb-4">Pengaturan Akun</h4>
                        
                        <div class="grid grid-cols-2 gap-4">
                            {{-- Active Status --}}
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       name="is_active" 
                                       id="is_active" 
                                       value="1"
                                       {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                       class="rounded border-slate-300 text-slate-700 shadow-sm focus:ring-slate-500"
                                       {{ $user->isSuperAdmin() && $user->id !== Auth::id() ? 'disabled' : '' }}>
                                <label for="is_active" class="ml-2 text-sm text-slate-600">
                                    Akun Aktif
                                </label>
                                @if($user->isSuperAdmin() && $user->id !== Auth::id())
                                    <span class="ml-2 text-xs text-amber-600">(Tidak dapat diubah)</span>
                                @endif
                            </div>

                            {{-- Verify Email --}}
                            @if(!$user->email_verified_at)
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       name="verify_email" 
                                       id="verify_email" 
                                       value="1"
                                       class="rounded border-slate-300 text-slate-700 shadow-sm focus:ring-slate-500">
                                <label for="verify_email" class="ml-2 text-sm text-slate-600">
                                    Verifikasi Email
                                </label>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-8 pt-6 border-t border-slate-100">
                    <a href="{{ route('users.show', $user->id) }}" 
                       class="px-6 py-3 border border-slate-300 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition shadow-lg shadow-slate-200">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        // Preview avatar before upload
        document.getElementById('avatar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('avatarPreview');
                    if (preview) {
                        preview.src = e.target.result;
                    } else {
                        const container = document.querySelector('.h-20.w-20');
                        const img = document.createElement('img');
                        img.id = 'avatarPreview';
                        img.src = e.target.result;
                        img.className = 'h-full w-full object-cover';
                        container.innerHTML = '';
                        container.appendChild(img);
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
    @endpush
</x-app-layout>
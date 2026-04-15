<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6"
          enctype="multipart/form-data">
        @csrf
        @method('patch')

        {{-- Nama --}}
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                          :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                          :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification"
                                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Phone --}}
        <div>
            <x-input-label for="phone" value="Nomor HP" />
            <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full"
                          :value="old('phone', $user->phone)" autocomplete="tel"
                          placeholder="08xxxxxxxxxx" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        {{-- ======================== DOKUMEN IDENTITAS ======================== --}}
        <div class="border-t pt-6 mt-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">📋 Data Diri (Wajib untuk Peminjaman)</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Upload KTP / Kartu Pelajar dan foto diri agar bisa meminjam alat.</p>
                </div>
                {{-- Badge status kelengkapan --}}
                @if($user->hasCompleteProfile())
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                        ✅ Data Lengkap
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                        ⚠️ Belum Lengkap
                    </span>
                @endif
            </div>

            <div class="space-y-6">

                {{-- ---- KTP / Kartu Pelajar ---- --}}
                <div class="bg-gray-50 rounded-lg p-4">
                    <x-input-label value="KTP / Kartu Pelajar / Kartu Mahasiswa" />
                    <p class="text-xs text-gray-500 mb-3">Format: JPG, JPEG, PNG, PDF · Maks. 2MB</p>

                    {{-- Preview file saat ini --}}
                    @if($user->identity_file)
                        <div class="mb-3 flex items-center gap-3 p-3 bg-white border border-green-200 rounded-lg">
                            @php $ext = pathinfo($user->identity_file, PATHINFO_EXTENSION); @endphp
                            @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                                <img src="{{ Storage::url($user->identity_file) }}"
                                     alt="KTP" class="h-16 w-24 object-cover rounded border">
                            @else
                                <div class="h-16 w-24 flex items-center justify-center bg-gray-100 rounded border text-2xl">📄</div>
                            @endif
                            <div>
                                <p class="text-xs font-medium text-green-700">✅ Sudah diupload</p>
                                <a href="{{ Storage::url($user->identity_file) }}" target="_blank"
                                   class="text-xs text-blue-600 hover:underline">Lihat file →</a>
                            </div>
                        </div>
                    @endif

                    {{-- Tombol kamera --}}
                    <div class="mb-2">
                        <button type="button" onclick="openCamera('identity')"
                                class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs hover:bg-blue-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Foto dengan Kamera
                        </button>
                    </div>

                    {{-- Area kamera KTP --}}
                    <div id="camera-container-identity" class="hidden mb-3">
                        <div class="relative bg-black rounded-lg overflow-hidden">
                            <video id="camera-stream-identity" class="w-full" style="max-height:300px;object-fit:cover;" autoplay playsinline></video>
                            <canvas id="camera-canvas-identity" class="hidden"></canvas>
                            <div class="absolute bottom-3 left-0 right-0 flex justify-center">
                                <button type="button" onclick="capturePhoto('identity')"
                                        class="bg-white text-gray-800 rounded-full p-3 shadow-lg hover:bg-gray-100">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" stroke-width="2"/>
                                        <circle cx="12" cy="12" r="3" fill="currentColor"/>
                                    </svg>
                                </button>
                            </div>
                            <button type="button" onclick="closeCamera('identity')"
                                    class="absolute top-3 right-3 bg-red-600 text-white rounded-full p-1.5 hover:bg-red-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <input type="file" name="identity_file" id="identity_file_input"
                           accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full text-sm border border-gray-300 rounded-md p-2 focus:border-blue-500 focus:ring-blue-500">
                    <x-input-error class="mt-1" :messages="$errors->get('identity_file')" />

                    {{-- Preview baru --}}
                    <div id="photoPreview-identity" class="mt-2 hidden">
                        <img id="previewImage-identity" src="#" alt="Preview"
                             class="max-h-32 rounded border-2 border-blue-300">
                    </div>
                </div>

                {{-- ---- Foto Diri ---- --}}
                <div class="bg-gray-50 rounded-lg p-4">
                    <x-input-label value="Foto Diri (Selfie)" />
                    <p class="text-xs text-gray-500 mb-3">Format: JPG, JPEG, PNG · Maks. 2MB</p>

                    {{-- Preview file saat ini --}}
                    @if($user->self_photo)
                        <div class="mb-3 flex items-center gap-3 p-3 bg-white border border-green-200 rounded-lg">
                            <img src="{{ Storage::url($user->self_photo) }}"
                                 alt="Foto Diri" class="h-16 w-16 object-cover rounded-full border-2 border-green-300">
                            <div>
                                <p class="text-xs font-medium text-green-700">✅ Sudah diupload</p>
                                <a href="{{ Storage::url($user->self_photo) }}" target="_blank"
                                   class="text-xs text-blue-600 hover:underline">Lihat foto →</a>
                            </div>
                        </div>
                    @endif

                    {{-- Tombol kamera --}}
                    <div class="mb-2">
                        <button type="button" onclick="openCamera('selfie')"
                                class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs hover:bg-blue-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Selfie dengan Kamera
                        </button>
                    </div>

                    {{-- Area kamera Selfie --}}
                    <div id="camera-container-selfie" class="hidden mb-3">
                        <div class="relative bg-black rounded-lg overflow-hidden">
                            <video id="camera-stream-selfie" class="w-full"
                                   style="max-height:300px;object-fit:cover;transform:scaleX(-1);" autoplay playsinline></video>
                            <canvas id="camera-canvas-selfie" class="hidden"></canvas>
                            <div class="absolute bottom-3 left-0 right-0 flex justify-center">
                                <button type="button" onclick="capturePhoto('selfie')"
                                        class="bg-white text-gray-800 rounded-full p-3 shadow-lg hover:bg-gray-100">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" stroke-width="2"/>
                                        <circle cx="12" cy="12" r="3" fill="currentColor"/>
                                    </svg>
                                </button>
                            </div>
                            <button type="button" onclick="closeCamera('selfie')"
                                    class="absolute top-3 right-3 bg-red-600 text-white rounded-full p-1.5 hover:bg-red-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <input type="file" name="self_photo" id="self_photo_input"
                           accept="image/*"
                           class="w-full text-sm border border-gray-300 rounded-md p-2 focus:border-blue-500 focus:ring-blue-500">
                    <x-input-error class="mt-1" :messages="$errors->get('self_photo')" />

                    {{-- Preview baru --}}
                    <div id="photoPreview-selfie" class="mt-2 hidden">
                        <img id="previewImage-selfie" src="#" alt="Preview"
                             class="h-32 w-32 object-cover rounded-full border-2 border-blue-300">
                    </div>
                </div>
            </div>
        </div>
        {{-- ======================== END DOKUMEN ======================== --}}

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                   x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

{{-- ===== SCRIPT KAMERA (hanya load sekali di halaman profile) ===== --}}
<script>
(function () {
    const streams = { identity: null, selfie: null };

    window.openCamera = function (type) {
        const other = type === 'identity' ? 'selfie' : 'identity';
        if (streams[other]) closeCamera(other);

        if (!navigator.mediaDevices?.getUserMedia) {
            alert('Browser Anda tidak mendukung kamera. Silakan upload file manual.');
            return;
        }

        navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: type === 'selfie' ? 'user' : 'environment',
                width: { ideal: 1280 }, height: { ideal: 720 }
            },
            audio: false
        })
        .then(stream => {
            streams[type] = stream;
            document.getElementById(`camera-stream-${type}`).srcObject = stream;
            document.getElementById(`camera-container-${type}`).classList.remove('hidden');
        })
        .catch(() => alert('Tidak dapat mengakses kamera. Pastikan izin kamera sudah diberikan.'));
    };

    window.capturePhoto = function (type) {
        const video  = document.getElementById(`camera-stream-${type}`);
        const canvas = document.getElementById(`camera-canvas-${type}`);
        canvas.width  = video.videoWidth;
        canvas.height = video.videoHeight;

        const ctx = canvas.getContext('2d');
        if (type === 'selfie') { ctx.translate(canvas.width, 0); ctx.scale(-1, 1); }
        ctx.drawImage(video, 0, 0);
        if (type === 'selfie') ctx.setTransform(1, 0, 0, 1, 0, 0);

        canvas.toBlob(blob => {
            const file = new File([blob], type === 'identity' ? 'ktp-capture.jpg' : 'selfie-capture.jpg', { type: 'image/jpeg' });
            const inputId = type === 'identity' ? 'identity_file_input' : 'self_photo_input';
            const dt = new DataTransfer();
            dt.items.add(file);
            const input = document.getElementById(inputId);
            input.files = dt.files;
            input.dispatchEvent(new Event('change'));
            closeCamera(type);
        }, 'image/jpeg', 0.95);
    };

    window.closeCamera = function (type) {
        if (streams[type]) {
            streams[type].getTracks().forEach(t => t.stop());
            streams[type] = null;
        }
        document.getElementById(`camera-container-${type}`).classList.add('hidden');
    };

    // Preview foto
    ['identity_file_input', 'self_photo_input'].forEach(id => {
        const input = document.getElementById(id);
        if (!input) return;
        const type = id.includes('identity') ? 'identity' : 'selfie';
        input.addEventListener('change', () => {
            if (!input.files[0]) return;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById(`previewImage-${type}`).src = e.target.result;
                document.getElementById(`photoPreview-${type}`).classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        });
    });
})();
</script>
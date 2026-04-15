<x-guest-layout>
    {{-- Leaflet --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        #map {
            width: 100%;
            height: 300px;
        }

        .glass {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .form-input {
            background: rgba(255,255,255,0.7);
            border: 1px solid #ddd6fe;
            color: #374151;
        }

        .form-input:focus {
            border-color: #a78bfa;
            box-shadow: 0 0 0 1px #a78bfa;
            outline: none;
        }
    </style>

    <div class="glass w-full max-w-2xl p-8">

        <h2 class="text-3xl font-semibold mb-2 text-gray-800">
            Register
        </h2>
        <p class="text-sm text-gray-600 mb-6">
            Buat akun baru untuk sistem peminjaman barang
        </p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <x-input-label value="Name" class="text-gray-700"/>
                    <x-text-input name="name"
                        class="block mt-1 w-full rounded-xl form-input"
                        :value="old('name')"
                        required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500" />
                </div>

                <div>
                    <x-input-label value="Email" class="text-gray-700"/>
                    <x-text-input name="email" type="email"
                        class="block mt-1 w-full rounded-xl form-input"
                        :value="old('email')"
                        required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
                </div>
            </div>

            <div class="mb-4">
                <x-input-label value="Phone" class="text-gray-700"/>
                <x-text-input name="phone"
                    class="block mt-1 w-full rounded-xl form-input"
                    :value="old('phone')"
                    required />
                <x-input-error :messages="$errors->get('phone')" class="mt-2 text-red-500" />
            </div>

            <div class="mb-4">
                <x-input-label value="Address Detail" class="text-gray-700"/>
                <textarea name="address_detail"
                    class="w-full mt-1 rounded-xl form-input"
                    rows="2"
                    required>{{ old('address_detail') }}</textarea>
                <x-input-error :messages="$errors->get('address_detail')" class="mt-2 text-red-500" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <x-input-label value="Province" class="text-gray-700"/>
                    <select id="province_code" name="province_code"
                        class="w-full mt-1 rounded-xl form-input"
                        required>
                        <option value="">Select Province</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->code }}" {{ old('province_code') == $province->code ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('province_code')" class="mt-2 text-red-500" />
                </div>

                <div>
                    <x-input-label value="City" class="text-gray-700"/>
                    <select id="city_code" name="city_code"
                        class="w-full mt-1 rounded-xl form-input"
                        required>
                        <option value="">Select City</option>
                    </select>
                    <x-input-error :messages="$errors->get('city_code')" class="mt-2 text-red-500" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <x-input-label value="District" class="text-gray-700"/>
                    <select id="district_code" name="district_code"
                        class="w-full mt-1 rounded-xl form-input"
                        required>
                        <option value="">Select District</option>
                    </select>
                    <x-input-error :messages="$errors->get('district_code')" class="mt-2 text-red-500" />
                </div>

                <div>
                    <x-input-label value="Village" class="text-gray-700"/>
                    <select id="village_code" name="village_code"
                        class="w-full mt-1 rounded-xl form-input">
                        <option value="">Select Village</option>
                    </select>
                    <x-input-error :messages="$errors->get('village_code')" class="mt-2 text-red-500" />
                </div>
            </div>

            <div class="mb-4">
                <x-input-label value="Postal Code" class="text-gray-700"/>
                <x-text-input name="postal_code"
                    class="block mt-1 w-full rounded-xl form-input"
                    :value="old('postal_code')"/>
                <x-input-error :messages="$errors->get('postal_code')" class="mt-2 text-red-500" />
            </div>

            <!-- MAP -->
            <div class="mb-4">
                <x-input-label value="Location" class="text-gray-700"/>
                <div id="map" class="mt-1 rounded-xl overflow-hidden"></div>
                <small class="text-gray-500 mt-1 block">
                    Lokasi otomatis dari alamat, bisa klik ulang di peta
                </small>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <x-input-label value="Password" class="text-gray-700"/>
                    <x-text-input name="password" type="password"
                        class="block mt-1 w-full rounded-xl form-input"
                        required />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
                </div>

                <div>
                    <x-input-label value="Confirm Password" class="text-gray-700"/>
                    <x-text-input name="password_confirmation" type="password"
                        class="block mt-1 w-full rounded-xl form-input"
                        required />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500" />
                </div>
            </div>

            <button type="submit"
                class="w-full py-3 rounded-xl font-semibold text-white
                bg-gradient-to-r from-indigo-400 to-purple-400
                hover:from-indigo-500 hover:to-purple-500 transition">
                Register
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-purple-600 font-medium hover:underline">
                Login
            </a>
        </p>

    </div>

    {{-- Hidden lat lng --}}
    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- Map --}}
    <script>
        const map = L.map('map').setView([-2.5489, 118.0149], 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let marker;

        function setMarker(lat, lng, zoom = 13) {
            map.setView([lat, lng], zoom);
            $('#latitude').val(lat);
            $('#longitude').val(lng);

            if (marker) marker.setLatLng([lat, lng]);
            else marker = L.marker([lat, lng]).addTo(map);
        }

        function geocode(text, zoom = 12) {
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${text}`)
                .then(res => res.json())
                .then(data => {
                    if (data.length) {
                        setMarker(data[0].lat, data[0].lon, zoom);
                    }
                });
        }

        map.on('click', e => {
            setMarker(e.latlng.lat, e.latlng.lng, map.getZoom());
        });
    </script>

    {{-- Cascading --}}
    <script>
        $('#province_code').change(function () {
            geocode($('#province_code option:selected').text(), 7);

            $.get('{{ route("api.cities") }}', { province_code: this.value }, res => {
                $('#city_code').html('<option value="">Select City</option>');
                $('#district_code').html('<option value="">Select District</option>');
                $('#village_code').html('<option value="">Select Village</option>');
                res.forEach(v =>
                    $('#city_code').append(`<option value="${v.code}">${v.name}</option>`)
                );
            });
        });

        $('#city_code').change(function () {
            geocode($('#city_code option:selected').text(), 11);

            $.get('{{ route("api.districts") }}', { city_code: this.value }, res => {
                $('#district_code').html('<option value="">Select District</option>');
                $('#village_code').html('<option value="">Select Village</option>');
                res.forEach(v =>
                    $('#district_code').append(`<option value="${v.code}">${v.name}</option>`)
                );
            });
        });

        $('#district_code').change(function () {
            geocode($('#district_code option:selected').text(), 13);

            $.get('{{ route("api.villages") }}', { district_code: this.value }, res => {
                $('#village_code').html('<option value="">Select Village</option>');
                res.forEach(v =>
                    $('#village_code').append(`<option value="${v.code}">${v.name}</option>`)
                );
            });
        });

        $('#village_code').change(function () {
            geocode($('#village_code option:selected').text(), 15);
        });
    </script>
</x-guest-layout>

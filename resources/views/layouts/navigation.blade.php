<nav x-data="{ open: false }" class="glass mx-6 mt-6 rounded-xl shadow-sm">
    <div class="px-6">
        <div class="flex justify-between h-16 items-center">

            <!-- LEFT -->
            <div class="flex items-center gap-10">

                {{-- LOGO / NAMA APLIKASI --}}
                <a href="
                    @if(Auth::user()->isSuperAdmin())
                        {{ route('superadmin.dashboard') }}
                    @elseif(Auth::user()->isAdmin())
                        {{ route('dashboard.admin') }}
                    @else
                        {{ route('dashboard.user') }}
                    @endif
                "
                class="text-xl font-semibold tracking-wide text-slate-700">
                    {{ config('app.name') }}
                </a>

                <!-- MENU DESKTOP -->
                <div class="hidden md:flex gap-6 text-sm font-medium">

                    {{-- ================= SUPER ADMIN ================= --}}
                    @if(Auth::user()->isSuperAdmin())

                        <x-nav-link :href="route('superadmin.dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('superadmin.users')">
                            Pengguna
                        </x-nav-link>

                        <x-nav-link :href="route('superadmin.admins')">
                            Admin
                        </x-nav-link>

                        <x-nav-link :href="route('superadmin.items')">
                            Alat
                        </x-nav-link>

                        <x-nav-link :href="route('superadmin.rentals')">
                            Peminjaman
                        </x-nav-link>

                        <x-nav-link :href="route('vouchers.index')">
                            Voucher
                        </x-nav-link>

                        {{-- ========== MENU REQUEST ADMIN (TAMBAHAN) ========== --}}
                        @php
                            $pendingRequestsCount = \App\Models\AdminRequest::where('status', 'pending')->count();
                        @endphp
                        <x-nav-link :href="route('superadmin.admin-requests.index')" class="relative">
                            Request Admin
                            @if($pendingRequestsCount > 0)
                                <span class="absolute -top-2 -right-4 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">
                                    {{ $pendingRequestsCount }}
                                </span>
                            @endif
                        </x-nav-link>

                    {{-- ================= ADMIN ================= --}}
                    @elseif(Auth::user()->isAdmin())

                        <x-nav-link :href="route('dashboard.admin')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('categories.index')">
                            Kategori
                        </x-nav-link>

                        <x-nav-link :href="route('tools.index')">
                            Alat
                        </x-nav-link>

                        <x-nav-link :href="route('tool_photo.index')">
                            Foto Alat
                        </x-nav-link>

                        <x-nav-link :href="route('rentals.index')">
                            Peminjaman
                        </x-nav-link>

                        <x-nav-link :href="route('admin.rentals.index')">
                            Persetujuan
                        </x-nav-link>

                        <x-nav-link :href="route('payments.index')">
                            Pembayaran
                        </x-nav-link>

                        <x-nav-link :href="route('maintenance.index')">
                            Perawatan
                        </x-nav-link>

                        <x-nav-link :href="route('vouchers.index')">
                            Voucher
                        </x-nav-link>

                    {{-- ================= PENGGUNA BIASA ================= --}}
                    @else

                        <x-nav-link :href="route('dashboard.user')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('tools.index')">
                            Alat
                        </x-nav-link>

                        <x-nav-link :href="route('rentals.index')">
                            Peminjaman
                        </x-nav-link>

                        {{-- ===== KERANJANG (hanya untuk user biasa) ===== --}}
                        @if(!Auth::user()->isAdmin() && !Auth::user()->isSuperAdmin())
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
                            @endphp

                            {{-- Desktop --}}
                            <a href="{{ route('cart.index') }}"
                               class="relative flex items-center gap-1 text-slate-600 hover:text-slate-900 font-medium text-sm">
                                🛒
                                @if($cartCount > 0)
                                    <span id="cart-count-badge"
                                          class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-4 h-4 flex items-center justify-center rounded-full font-bold">
                                        {{ $cartCount }}
                                    </span>
                                @else
                                    <span id="cart-count-badge" class="hidden absolute -top-2 -right-2 bg-red-500 text-white text-xs w-4 h-4 flex items-center justify-center rounded-full font-bold"></span>
                                @endif
                                Keranjang
                            </a>
                        @endif

                        <x-nav-link :href="route('tool_photo.index')">
                            Foto Alat
                        </x-nav-link>

                        <x-nav-link :href="route('payments.index')">
                            Pembayaran
                        </x-nav-link>

                    @endif

                </div>
            </div>

            <!-- SISI KANAN -->
            <div class="flex items-center gap-6">

                {{-- NOTIFIKASI (ADMIN + SUPERADMIN) --}}
                @if(Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())

                    @php
                        $unreadNotif = \App\Models\Notification::where('user_id', auth()->id())
                            ->where('is_read', false)
                            ->count();
                    @endphp

                    <a href="{{ route('notifications.index') }}"
                        class="relative text-slate-600 hover:text-slate-900 text-lg">

                        🔔

                        @if($unreadNotif > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 rounded-full">
                                {{ $unreadNotif }}
                            </span>
                        @endif
                    </a>
                @endif

                {{-- DROPDOWN PENGGUNA --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="text-slate-700 hover:text-slate-900 font-medium">
                            {{ Auth::user()->name }}
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            Profil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>

                    </x-slot>
                </x-dropdown>

                {{-- TOMBOL MOBILE --}}
                <button @click="open = ! open"
                        class="md:hidden text-slate-700 text-xl">
                    ☰
                </button>

            </div>
        </div>
    </div>

    <!-- ================= MENU MOBILE ================= -->
    <div x-show="open" class="md:hidden border-t border-gray-200 px-6 py-4 space-y-2">

        {{-- SUPER ADMIN --}}
        @if(Auth::user()->isSuperAdmin())

            <x-responsive-nav-link :href="route('superadmin.dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('superadmin.users')">
                Pengguna
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('superadmin.admins')">
                Admin
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('superadmin.items')">
                Alat
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('superadmin.rentals')">
                Peminjaman
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('vouchers.index')">
                Voucher
            </x-responsive-nav-link>

            {{-- ========== MENU REQUEST ADMIN MOBILE (TAMBAHAN) ========== --}}
            @php
                $pendingRequestsCountMobile = \App\Models\AdminRequest::where('status', 'pending')->count();
            @endphp
            <x-responsive-nav-link :href="route('superadmin.admin-requests.index')" class="relative">
                Request Admin
                @if($pendingRequestsCountMobile > 0)
                    <span class="ml-2 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">
                        {{ $pendingRequestsCountMobile }}
                    </span>
                @endif
            </x-responsive-nav-link>

        {{-- ADMIN --}}
        @elseif(Auth::user()->isAdmin())

            <x-responsive-nav-link :href="route('dashboard.admin')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('categories.index')">
                Kategori
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('tools.index')">
                Alat
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('tool_photo.index')">
                Foto Alat
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('rentals.index')">
                Peminjaman
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('admin.rentals.index')">
                Persetujuan
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('payments.index')">
                Pembayaran
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('maintenance.index')">
                Perawatan
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('vouchers.index')">
                Voucher
            </x-responsive-nav-link>

        {{-- PENGGUNA BIASA --}}
        @else

            <x-responsive-nav-link :href="route('dashboard.user')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('tools.index')">
                Alat
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('rentals.index')">
                Peminjaman
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('tool_photo.index')">
                Foto Alat
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('payments.index')">
                Pembayaran
            </x-responsive-nav-link>

        @endif

    </div>
</nav>
<x-guest-layout>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }
    </style>
  
    <div class="glass w-full max-w-md p-8">

        <!-- TITLE -->
        <h2 class="text-3xl font-semibold mb-2 text-gray-800">
            Login
        </h2>
        <p class="text-sm text-gray-600 mb-6">
            Masuk ke sistem peminjaman alat laboratorium
        </p>

        <x-auth-session-status class="mb-4 text-green-600" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- EMAIL -->
            <div class="mb-4">
                <x-input-label for="email" value="Email" class="text-gray-700"/>
                <x-text-input id="email"
                    class="block mt-1 w-full rounded-lg bg-white border-gray-300 text-gray-900 placeholder-gray-400 focus:border-purple-400 focus:ring-purple-400"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
            </div>

            <!-- PASSWORD -->
            <div class="mb-4">
                <x-input-label for="password" value="Password" class="text-gray-700"/>
                <x-text-input id="password"
                    class="block mt-1 w-full rounded-lg bg-white border-gray-300 text-gray-900 placeholder-gray-400 focus:border-purple-400 focus:ring-purple-400"
                    type="password"
                    name="password"
                    required />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600" />
            </div>

            <!-- REMEMBER -->
            <div class="flex items-center justify-between mb-6 text-sm">
                <label class="inline-flex items-center text-gray-700">
                    <input type="checkbox"
                        name="remember"
                        class="rounded bg-white border-gray-300 text-purple-500 focus:ring-purple-400">
                    <span class="ml-2">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-gray-600 hover:text-gray-800"
                    href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- BUTTON -->
            <button type="submit"
                class="w-full py-3 rounded-lg font-semibold text-white
                bg-gradient-to-r from-indigo-400 to-purple-400
                hover:from-indigo-500 hover:to-purple-500 transition">
                Login
            </button>
        </form>

        <!-- REGISTER -->
        <p class="text-center text-sm text-gray-600 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-gray-800 font-medium hover:underline">
                Register
            </a>
        </p>

    </div>
</x-guest-layout>

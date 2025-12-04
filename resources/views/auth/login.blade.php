<x-guest-layout>

    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Welcome Back 👋</h2>

    <p class="text-gray-600 text-sm mb-6 text-center">
        Log in to continue your productivity journey.
    </p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="'Email Address'" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="'Password'" />
            <x-text-input id="password" class="block mt-1 w-full"
                type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class=" mt-4 flex items-center justify-between ">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500"
                    name="remember">
                <span class="ms-2 text-sm text-gray-700">Remember me</span>
            </label>
            <a class="text-sm text-gray-600 hover:text-gray-900"
                href="{{ route('register') }}">
                Don't have an account?
            </a>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 hover:text-gray-900"
                    href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
            
            <x-primary-button class="ms-3">Log In</x-primary-button>
        </div>
    </form>

</x-guest-layout>

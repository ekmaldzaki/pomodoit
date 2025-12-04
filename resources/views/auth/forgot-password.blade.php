<x-guest-layout>

    <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">Forgot Password?</h2>

    <p class="text-gray-600 text-sm mb-6 text-center">
        Don’t worry. Enter your email and we’ll send you a reset link.
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="'Email Address'" />
            <x-text-input id="email" class="block mt-1 w-full"
                type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-6">
            <x-primary-button>Send Reset Link</x-primary-button>
        </div>
    </form>

</x-guest-layout>

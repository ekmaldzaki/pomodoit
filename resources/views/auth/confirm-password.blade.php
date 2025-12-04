<x-guest-layout>

    <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">Confirm Your Password</h2>
    <p class="text-gray-600 text-sm mb-6 text-center">
        Please enter your password to continue.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" :value="'Password'" />
            <x-text-input id="password" class="block mt-1 w-full"
                type="password" name="password" required autofocus />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-6">
            <x-primary-button>Confirm</x-primary-button>
        </div>
    </form>

</x-guest-layout>

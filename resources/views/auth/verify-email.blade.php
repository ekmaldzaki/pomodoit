<x-guest-layout>

    <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">Verify Your Email</h2>

    <p class="text-gray-600 text-sm mb-6 text-center">
        Please check your inbox for a verification link.  
        Didn’t receive anything? Request another below.
    </p>

    @if (session('status') == 'verification-link-sent')
        <p class="text-green-600 text-sm mb-4 text-center">
            A new verification link has been sent to your email.
        </p>
    @endif

    <div class="flex items-center justify-between mt-6">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>Resend Email</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">
                Log Out
            </button>
        </form>
    </div>

</x-guest-layout>

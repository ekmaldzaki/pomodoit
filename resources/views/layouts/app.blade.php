<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>PomoDoit</title>
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
    document.addEventListener('alpine:init', () => {
        console.log('Alpine initialized');
    });
</script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        <!-- Toast Notification -->
<div 
    id="toast"
    x-data="{ show: false, message: '', type: 'success' }"
    x-show="show"
    x-transition.opacity.duration.300ms
    x-cloak
    class="fixed bottom-5 right-5 px-4 py-3 rounded-lg shadow-lg z-50"
    :class="type === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white'"
    x-text="message">
</div>

<script>
document.addEventListener("alpine:initialized", () => {
    window.addEventListener('notify', e => {
        let toast = Alpine.$data(document.getElementById('toast'));

        if (!toast) return; // defensive: if toast not found, bail out

        toast.message = e.detail.message;
        toast.type = e.detail.type || 'success';
        toast.show = true;

        setTimeout(() => toast.show = false, 2500);
    });
});
</script>

@if(session('notify'))
<script>
document.addEventListener('alpine:initialized', () => {
    window.dispatchEvent(new CustomEvent('notify', {
        detail: @json(session('notify'))
    }));
});
</script>
@endif
    </body>
</html>

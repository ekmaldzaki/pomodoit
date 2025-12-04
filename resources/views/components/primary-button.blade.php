<button 
    {{ $attributes->merge(['type' => 'submit', 'class' => 'px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition']) }}
    x-data="{ loading: false }"
    x-on:click="loading = true"
>
    <span x-show="!loading">{{ $slot }}</span>
    <span x-show="loading" class="flex items-center gap-2">
        <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" stroke="white" stroke-width="4" fill="transparent"></circle>
        </svg>
        Loading...
    </span>
</button>
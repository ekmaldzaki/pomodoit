<x-app-layout>

    <div class="max-w-6xl mx-auto py-16 px-6">

        {{-- Greeting --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-4">
            Welcome back, {{ Auth::user()->name }} 👋
        </h1>

        <p class="text-gray-600 text-lg mb-10">
            Stay focused. Stay productive. What do you want to do today?
        </p>

        {{-- Main Card --}}
        <div class="bg-white shadow-lg rounded-2xl p-10">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

                {{-- Left side text --}}
                <div>
                    <h2 class="text-2xl font-semibold text-gray-800 mb-3">
                        Productivity Tools
                    </h2>
                    <p class="text-gray-600 mb-6">
                        Manage your tasks and stay on track with the Pomodoro technique, all in one place.
                    </p>

                    <a href="{{ route('todos.index') }}"
                        class="inline-block px-6 py-3 bg-blue-600 text-white text-lg rounded-xl shadow hover:bg-blue-700 transition">
                        Open Pomodoro & To-Do
                    </a>
                </div>

                {{-- Right side illustration --}}
                <div class="flex justify-center">
                    <svg class="w-48 h-48 text-blue-500" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="45" class="opacity-20" />
                        <path d="M35 60 L50 30 L65 60 Z" class="opacity-50" />
                        <circle cx="50" cy="72" r="5" />
                    </svg>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>

<x-app-layout>

    <div class="max-w-6xl mx-auto px-6 py-16">

        <h1 class="text-2xl font-bold mb-6">Productivity Dashboard</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Pomodoro Section --}}
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Pomodoro Timer</h2>

                <div id="timer-status" class="text-lg font-semibold mb-2 text-gray-600">
                    Waktu fokus
                </div>

                <div class="text-center">
                    <div id="timer-display" class="text-5xl font-bold mb-6">
                        25:00
                    </div>

                    <div class="flex justify-center gap-3 mb-4">
                        <button id="start-btn" class="px-4 py-2 bg-green-600 text-white rounded-xl">
                            Start
                        </button>
                        <button id="pause-btn" class="px-4 py-2 bg-yellow-500 text-white rounded-xl">
                            Pause
                        </button>
                        <button id="reset-btn" class="px-4 py-2 bg-red-600 text-white rounded-xl">
                            Reset
                        </button>
                    </div>

                    {{-- Custom time --}}
                    <div class="flex justify-center gap-3 mt-4">
                        <input id="custom-work" type="number" min="1"
                            class="w-20 border rounded-lg p-2 text-center"
                            placeholder="Work">

                        <input id="custom-break" type="number" min="1"
                            class="w-20 border rounded-lg p-2 text-center"
                            placeholder="Break">

                        <button id="apply-custom" class="px-3 py-2 bg-blue-600 text-white rounded-lg">
                            Apply
                        </button>
                    </div>
                </div>
            </div>

            {{-- To-Do Section --}}
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-semibold mb-4">To-Do List</h2>

                {{-- Add Item --}}
                <form action="{{ route('todos.store') }}" method="POST" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="title"
                        class="flex-1 border rounded-lg p-2"
                        placeholder="Add new task..." required>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded-xl">
                        Add
                    </button>
                </form>

                {{-- Items --}}
                <ul class="space-y-3">
                    @foreach ($todos as $todo)
                    <li class="flex justify-between bg-gray-100 p-3 rounded-xl">

                            <div class="flex items-center">
        <span class="text-gray-800">
            {{ $todo->title }}
        </span>
    </div>

                        <div class="flex gap-3">
                            {{-- Edit --}}
                            <button
                                onclick="openEditModal('{{ $todo->id }}', '{{ $todo->title }}')"
                                class="text-blue-600 hover:underline">
                                Edit
                            </button>

                            {{-- Delete --}}
                            <button 
                                class="text-red-500 hover:underline"
                                onclick="openDeleteModal('{{ route('todos.destroy', $todo) }}')"
                            >
                                Delete
                            </button>
                        </div>

                    </li>
                    @endforeach
                </ul>
            </div>

        </div>

    </div>

    {{-- Edit Modal --}}
    <div id="editModal"
        class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">

        <div class="bg-white p-6 rounded-xl w-80 shadow-lg">
            <h2 class="text-lg font-semibold mb-3">Edit Task</h2>

            <form id="editForm" method="POST">
                @csrf
                @method('PATCH')

                <input id="editInput" type="text"
                    name="title"
                    class="w-full border rounded-lg p-2 mb-4"
                    required>

                <div class="flex justify-end gap-3">
                    <button type="button"
                        onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-300 rounded-lg">
                        Cancel
                    </button>

                    <button
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                        Save
                    </button>
                </div>

            </form>
        </div>

    </div>

    <!-- Delete Modal -->
    <div id="deleteModal"
        class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">

        <div class="bg-white p-6 rounded-xl w-80 shadow-lg">
            <h2 class="text-lg font-semibold mb-3">Delete Task</h2>

            <p class="text-gray-700 mb-4">Are you sure you want to delete this task?</p>

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="flex justify-end gap-3">
                    <button type="button"
                        onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-300 rounded-lg">
                        Cancel
                    </button>

                    <button class="px-4 py-2 bg-red-600 text-white rounded-lg">
                        Delete
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Pomodoro Script --}}
    <script>
    let workTime = 25 * 60;
    let breakTime = 5 * 60;
    let timeLeft = workTime;
    let timerInterval = null;
    let isWork = true;

    const display = document.getElementById("timer-display");
    const statusText = document.getElementById("timer-status");

    function updateDisplay() {
        let m = Math.floor(timeLeft / 60);
        let s = timeLeft % 60;
        display.textContent = `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    }

    function startTimer() {
        if (timerInterval) return;

        statusText.textContent = isWork ? "Waktu fokus" : "Waktu istirahat";

        timerInterval = setInterval(() => {
            timeLeft--;
            updateDisplay();

            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                timerInterval = null;

                statusText.textContent = "Waktu habis";

                isWork = !isWork;
                timeLeft = isWork ? workTime : breakTime;
            }
        }, 1000);
    }

    const pauseTimer = () => {
        clearInterval(timerInterval);
        timerInterval = null;
    };

    const resetTimer = () => {
        pauseTimer();
        timeLeft = workTime;
        isWork = true;
        updateDisplay();
        statusText.textContent = "Waktu fokus";
    };

    // buttons
    document.getElementById("start-btn").onclick = startTimer;
    document.getElementById("pause-btn").onclick = pauseTimer;
    document.getElementById("reset-btn").onclick = resetTimer;

    // custom apply
    document.getElementById("apply-custom").onclick = () => {
        const w = document.getElementById("custom-work").value;
        const b = document.getElementById("custom-break").value;

        if (w) workTime = w * 60;
        if (b) breakTime = b * 60;

        timeLeft = workTime;
        updateDisplay();
        statusText.textContent = "Waktu fokus";
    };

    updateDisplay();

    // Modal Logic Fix
    function openEditModal(id, title) {
    document.getElementById("editModal").classList.remove("hidden");
    document.getElementById("editInput").value = title;

    // FIX: gunakan Laravel route helper agar path selalu benar
    let url = "{{ route('todos.editTitle', ':id') }}";
    url = url.replace(':id', id);

    document.getElementById("editForm").action = url;
    }

    function closeEditModal() {
        document.getElementById("editModal").classList.add("hidden");
    }

        /* =====================
       DELETE MODAL LOGIC
    ===================== */

    function openDeleteModal(actionUrl) {
        const modal = document.getElementById("deleteModal");
        modal.classList.remove("hidden");

        document.getElementById("deleteForm").action = actionUrl;
    }

    function closeDeleteModal() {
        document.getElementById("deleteModal").classList.add("hidden");
    }

    </script>




</x-app-layout>

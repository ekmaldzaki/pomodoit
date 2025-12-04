<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function index() {
        $todos = auth()->user()->todos()->latest()->get();
        return view('todos.index', compact('todos'));
    }

    public function store(Request $request) {
        $request->validate(['title' => 'required']);
        
        auth()->user()->todos()->create([
            'title' => $request->title
        ]);

        return back()->with('notify', [
    'type' => 'success',
    'message' => 'Task created successfully!'
]);
    }

    public function update(Request $request, Todo $todo) {
    return back();
}

    public function destroy(Todo $todo) {
        $todo->delete();
        return back()->with('notify', [
    'type' => 'success',
    'message' => 'Task deleted.'
]);
    }

    public function editTitle(Request $request, Todo $todo)
{
    $request->validate([
        'title' => 'required|string|max:255',
    ]);

    $todo->update(['title' => $request->title]);

    return redirect()->back()->with('notify', [
        'type' => 'success',
        'message' => 'Task updated!'
    ]);
}
}

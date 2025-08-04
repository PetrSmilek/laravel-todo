<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('created_at', 'desc')->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255'
        ]);

        Task::create([
            'title' => $request->title,
            'completed' => false
        ]);

        return redirect()->route('tasks.index')->with('success', 'Úkol přidán');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|max:255'
        ]);

        $task = Task::findOrFail($id);
        $task->title = $request->title;
        $task->completed = $request->has('completed');
        $task->save();


        return redirect()->route('tasks.index')->with('success', 'Změny uloženy');
    }

    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Úkol smazán');
    }

    public function toggleCompleted($id)
    {
        $task = Task::findOrFail($id);
        $task->completed = !$task->completed;
        $task->save();

        return redirect()->route('tasks.index');
    }
}

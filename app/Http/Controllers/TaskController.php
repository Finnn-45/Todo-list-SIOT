<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->latest()->paginate(5); // ← INI YANG BENAR

        return view('index', compact('tasks'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Task::create([
            'title' => $request->title,
            'is_completed' => false
        ]);

        return redirect()->route('home');
    }

    public function destroy($id)
    {
        Task::findOrFail($id)->delete();
        return redirect()->back();
    }

    public function update($id)
    {
        $task = Task::findOrFail($id);
        $task->is_completed = !$task->is_completed;
        $task->save();

        return redirect()->back();
    }

    public function resetForm()
    {
        Task::truncate();
        return redirect()->route('home');
    }
}
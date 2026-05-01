<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $q      = $request->query('q', '');

        $query = Task::query();

        match ($filter) {
            'pending' => $query->pending(),
            'done'    => $query->done(),
            'overdue' => $query->overdue(),
            default   => null,
        };

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $query->orderByRaw("CASE WHEN deadline IS NULL THEN 1 ELSE 0 END, deadline ASC")
              ->orderBy('created_at', 'desc');

        $tasks = $query->paginate(15)->withQueryString();

        return view('tasks.index', compact('tasks', 'filter', 'q'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:pending,done'],
            'deadline'    => ['nullable', 'date'],
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:pending,done'],
            'deadline'    => ['nullable', 'date'],
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    public function toggle(Task $task)
    {
        $task->status = $task->status === 'done' ? 'pending' : 'done';
        $task->save();

        return response()->json(['status' => $task->status]);
    }
}

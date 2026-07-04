<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource (with search + status filter).
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $search = trim((string) $request->query('search', ''));
        $statusFilter = (string) $request->query('status', '');

        $query = Todo::latest()
            ->where('user_id', $userId)
            ->where('title', 'like', "%{$search}%");

        if ($statusFilter === 'overdue') {
            $query->overdue();
        } else {
            $query->status($statusFilter);
        }

        $todos = $query->paginate(5)->withQueryString();

        $overdueCount = Todo::where('user_id', $userId)->overdue()->count();

        return view('todos.index', [
            'todos' => $todos,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'overdueCount' => $overdueCount,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTodoRequest $request)
    {
        $data = $request->validated();

        $payload = [
            'title' => $data['title'],
            'user_id' => Auth::id(),
            'status' => Todo::STATUS_TODO,
            'due_date' => $data['due_date'] ?? null,
        ];

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('todo-files', 'public');
            $payload['file'] = $path;
            $payload['file_original_name'] = $request->file('file')->getClientOriginalName();
        }

        Todo::create($payload);

        return redirect()->route('todos.index')->with('status', 'created');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        $this->authorize('update', $todo);

        return view('todos.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTodoRequest $request, Todo $todo)
    {
        $this->authorize('update', $todo);

        $data = $request->validated();

        $todo->update([
            'title' => $data['title'],
            'due_date' => $data['due_date'] ?? null,
        ]);

        return redirect()->route('todos.index')->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $this->authorize('delete', $todo);

        if ($todo->file) {
            Storage::disk('public')->delete($todo->file);
        }

        $todo->delete();

        return redirect()->route('todos.index')->with('status', 'deleted');
    }

    /**
     * Move a task between todo / doing / done.
     */
    public function updateStatus(Request $request, Todo $todo)
    {
        $this->authorize('update', $todo);

        $request->validate([
            'status' => 'required|in:' . implode(',', Todo::STATUSES),
        ]);

        $todo->status = $request->input('status');
        $todo->is_complete = $todo->status === Todo::STATUS_DONE;
        $todo->save();

        return back();
    }

    /**
     * Remove the file attached to a task, keeping the task itself.
     */
    public function destroyFile(Todo $todo)
    {
        $this->authorize('update', $todo);

        if ($todo->file) {
            Storage::disk('public')->delete($todo->file);

            $todo->update([
                'file' => null,
                'file_original_name' => null,
            ]);
        }

        return back();
    }
}

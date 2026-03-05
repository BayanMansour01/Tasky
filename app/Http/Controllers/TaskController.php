<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\TaskRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller
{
    
    public function index()
    {
        /** @var \App\Models\User */
        
        $user = Auth::user();
        $tasks = $user->tasks()->latest()->paginate(10);
        return response()->json($tasks);
    }

    
    public function store(TaskRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        /** @var \App\Models\User */
        $user = Auth::user();
        $task = $user->tasks()->create($data);

        return response()->json([
            'message' => 'Task created successfully',
            'task' => $task
        ], 201);
    }

   
    public function show(Task $task)
    {
        $this->authorizeTask($task);

        return response()->json($task);
    }

   
    public function update(TaskRequest $request, Task $task)
    {
        $this->authorizeTask($task);

        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $task->update($data);

        return response()->json(['message' => 'Task updated', 'task' => $task]);
    }

    
    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        $task->delete();

        return response()->json(['message' => 'Task deleted']);
    }

   
    private function authorizeTask(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
    }
}

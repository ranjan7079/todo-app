<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
   

    public function index(Request $request)
    {
        $query = Task::where('user_id', auth()->id());        

        // Filter based on task status
        if ($request->filter === 'completed') {
            $query->where('is_completed', true);
        } elseif ($request->filter === 'pending') {
            $query->where('is_completed', false)
                ->whereDate('due_date', '>=', now());
        } elseif ($request->filter === 'overdue') {
            $query->where('is_completed', false)
                ->whereDate('due_date', '<', now());
        } elseif ($request->filter === 'next7days') {
            $query->whereBetween('due_date', [now(), now()->addDays(7)]);
        }       

        $tasks = $query->latest()->get();    
        $totalCount = $tasks->count();            

        $completed = Task::where('user_id', auth()->id())->where('is_completed', true)->count();
        $overdue = Task::where('user_id', auth()->id())->where('is_completed', false)
            ->where('due_date', '<', Carbon::today())
            ->count();
        $pending = Task::where('user_id', auth()->id())->where('is_completed', false)
            ->where('due_date', '>=', Carbon::today())
            ->count();

    

        return view('tasks.index', compact('tasks', 'completed', 'overdue', 'pending','totalCount'))->with('filter', $request->filter ?? 'all');
        
    }


    public function create()
    {
        return view('tasks.create');
    }

   public function store(TaskRequest $request)
    {
        $data = $request->validated();        
        $data['user_id'] = Auth::id();
        if (($data['status'] ?? 'pending') === 'completed') {
            $data['is_completed'] = true;
        }        
        Task::create($data);
        
        return redirect()->route('tasks.index')->with('success', 'Task created');
    }

    public function edit(Task $task)
    {        
        return view('tasks.edit', compact('task'));
    }

    public function update(TaskRequest $request, Task $task)
    {
        $data = $request->validated();

        if (($data['status'] ?? $task->status) === 'completed') {
            $data['is_completed'] = true;
        } else {
            $data['is_completed'] = false;
        }

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Task updated');
    }

    public function destroy(Task $task)
    {        
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }

    public function complete(Task $task)
    {        
        $task->update(['is_completed' => true, 'status'=> 'completed']);
        return back()->with('success', 'Task marked completed!');
    }


    
    public function dashboard()
    {
        $user = auth()->user();
        $completed = Task::where('user_id', $user->id)->where('is_completed', true)->count();
        $overdue = Task::where('user_id', $user->id)->where('is_completed', false)
            ->where('due_date', '<', Carbon::today())
            ->count();
        $pending = Task::where('user_id', $user->id)->where('is_completed', false)
            ->where('due_date', '>=', Carbon::today())
            ->count();

        return view('dashboard', compact('completed', 'overdue', 'pending'));
    }

}


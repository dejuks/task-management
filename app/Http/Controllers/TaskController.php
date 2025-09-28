<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $tasks=Task::all();
        return view('tasks.index',compact('tasks'));
    }
  

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'is_completed'=>'required'
        ]);
        Task::create($request->all());
       return redirect('tasks')->with('success','Task created successfully.');    
    }
    public function dashboard()
    {
        $totalTasks = Task::count();
        $completedTasks = Task::where('is_completed', '1')->count();
        $pendingTasks = Task::where('is_completed', '0')->count();
        return view('dashboard.content', compact('totalTasks', 'completedTasks', 'pendingTasks'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $task=Task::find($id);
        return view('tasks.edit',compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $task=Task::find($id);
        $task->title = $request->title;
        $task->description = $request->description;
        $task->is_completed = $request->status;
        $task->due_date = $request->due_date;
        $task->update();

        return redirect('tasks')->with('success','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $task=Task::find($id);
        $task->delete();
                return redirect('tasks')->with('success','Successfully Deleted');

    }
}

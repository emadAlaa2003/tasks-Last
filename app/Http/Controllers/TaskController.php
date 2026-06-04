<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index()
    {
        // $tasks = DB::table('tasks')->get();
        $tasks = Task::all();
        return view('tasks', compact('tasks'));
    }
    public function create(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
        ]);

        $task = new Task;
        $task->name = $request->name;
        $task->save();

        return redirect()->back();
    }
    public function destroy($id)
    {
        // DB::table('tasks')->where('id', $id)->delete();

        Task::destroy($id);

        return redirect()->back();
    }
    public function edit($id)
    {
        $task = Task::find($id);
        $tasks = Task::all();

        return view('tasks', compact('task', 'tasks'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $task = Task::find($request->id);

        $task->name = $request->name;
        $task->save();

        return redirect('tasks');
    }
}

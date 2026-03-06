<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        $query = Task::query();

        if($request->filled('search')){
            $query->where(function($q) use ($request){
              $q->where('title','LIKE','%'.$request->search.'%')
                ->orWhere('description','LIKE','%'.$request->search.'%');
            });
        }

        if($request->filled('status') && in_array($request->status,[
            Task::NOT_STARTED,
            Task::IN_PROGRESS,
            Task::COMPLETED,
        ])){
            $query->where('status',$request->status);
        }
        
        switch($request->sort_option){
            case 'due_date_asc':
                $query->orderBy('due_date','asc');
            break;
            case 'due_date_desc':
                $query->orderBy('due_date','DESC');
            break;
            case 'created_at_desc':
                $query->orderBy('created_at','DESC');
            break;
            case 'created_at_asc':
                $query->orderBy('created_at','ASC');
            break;
            default:
                $query->orderBy('id','DESC');
        }

        $tasks = $query->with('user')->paginate(10)->appends($request->all());

        return view('Tasks.index',compact('tasks'));
    }

    public function trash(Request $request)
    {
        $query = Task::query();

        if($request->filled('search')){
            $query->where(function($q) use ($request){
              $q->where('title','LIKE','%'.$request->search.'%')
                ->orWhere('description','LIKE','%'.$request->search.'%');
            });
        }

        if($request->filled('status') && in_array($request->status,[
            Task::NOT_STARTED,
            Task::IN_PROGRESS,
            Task::COMPLETED,
        ])){
            $query->where('status',$request->status);
        }
        
        switch($request->sort_option){
            case 'due_date_asc':
                $query->orderBy('due_date','asc');
            break;
            case 'due_date_desc':
                $query->orderBy('due_date','DESC');
            break;
            case 'created_at_desc':
                $query->orderBy('created_at','DESC');
            break;
            case 'created_at_asc':
                $query->orderBy('created_at','ASC');
            break;
            default:
                $query->orderBy('id','DESC');
        }

        $tasks = $query->onlyTrashed()->with('user')->paginate(10)->appends($request->all());

        return view('Tasks.trash',compact('tasks'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $data = array_merge($request->all(),[
            'user_id' => Auth::id()
        ]);
        Task::create($data);
        return redirect()->route('tasks.index')
        ->with('success','Create new task successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {   
        $task = Task::findOrFail($id);
        return view('Tasks.show',compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Task::findOrFail($id);
        return view('Tasks.edit',compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTaskRequest $request, string $id)
    {
        $task = Task::findOrFail($id);

        $task->update($request->only('title','description','due_date','status'));
        return redirect()->route('tasks.index')
        ->with('success','Update Task Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Task::findOrFail($id)->delete();
        return redirect()->route('tasks.index')->with('success','Delete task successfully');
    }
    public function updateStatus(Request $request, $id)
    {
      $validated=$request->validate([
        'status' => 'required|in:0,1,2',
      ]);
      $task = Task::findOrFail($id);
      $task->update([
        'status' => $validated['status']
      ]);
      return response()->json([
        'success' => true,
        'message' => "cập nhật trạng thái thành công",
        'status' => $task->status,
      ]);
    }
    public function restore($id)
    {
        Task::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('tasks.index')->with('success','Restore task successfully');
    }
    public function forceDelete($id)
    {
        Task::withTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('tasks.trash')->with('success','Force Delete task successfully');
    }
    public function forceDeleteAll()
    {
        Task::onlyTrashed()->forceDelete();
        return redirect()->route('tasks.trash')->with('success','Force Delete all successfully');
    }
}

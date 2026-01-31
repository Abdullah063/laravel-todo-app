<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\Category;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Todo::query();
        if($request->filled('search')){
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }


        $todos = $query->paginate(10);
        
        return view("pages.todos.index", compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('pages.todos.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer|exists:categories,id',
            'status' => 'required|string|in:pending,in_progress,completed',
            'priority' => 'required|string|in:low,medium,high',
            'due_date' => 'nullable|date_format:Y-m-d\TH:i',
            'is_stared' => 'nullable|boolean',
        ]);
        $validatedData['is_stared'] = $request->has('is_stared') ? 1 : 0;
        $validatedData['completed_at'] = null;
        $validatedData['user_id'] = auth()->id() ?? 1;
        $todo = Todo::create($validatedData);
        return redirect()->route('pages.todos.index')->with("success", "Todo created successfully");
    }
    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        return view("pages.todos.show", compact("todo"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)

    {

        $categories = Category::all();
        return view("pages.todos.edit", compact("todo", "categories"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer|exists:categories,id',
            'status' => 'required|string|in:pending,in_progress,completed',
            'priority' => 'required|string|in:low,medium,high',
            'due_date' => 'nullable|date_format:Y-m-d\TH:i',
            'is_stared' => 'nullable|boolean',
        ]);
        $validatedData['is_stared'] = $request->has('is_stared') ? 1 : 0;
        $todo->update($validatedData);

        return redirect(route('pages.todos.show', $todo->id))->with("success", "Todo updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect(route('pages.todos.index'))->with("success", "Todo deleted successfully");
    }
    public function check(Request $request, Todo $todo)
    {
        $checked = $request->input('checked');
        if ($checked) {
            $todo->status = 'completed';
            $todo->completed_at = now();
        } else {
            $todo->status = 'pending';
            $todo->completed_at = null;
        }
        $todo->save();
        return redirect()->back()->with("success","Todo status updated");
    }
}

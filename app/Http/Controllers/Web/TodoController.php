<?php

namespace App\Http\Controllers\Web;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Todo\StoreRequest;
use App\Http\Requests\Todo\UpdateRequest;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $todos = DB::table('todos')->get();

        // Fetch using eloquent
        $todos = Todo::paginate(10);
        return view('todos.index', [
            'todos' => $todos
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        //using Query Builder
        // DB::table('todos')->insert([
        //     [
        //         'title' => $request->title,
        //         'description' => $request->description
        //     ]
        // ]);

        // Using Eloquent
        Todo::create([
            'title'=>$request->title,
            'description'=>$request->description
        ]);

        return redirect()->route('todos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($todo)
    {
        //
        $todos = DB::table('todos')->find($todo);
        return view('todos.show', ['todos' => $todos]);
    }

    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($todo)
    {
        //
        $todos = DB::table('todos')->find($todo);

        return view('todos.edit', [
            'todos' => $todos
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $todo)
    {
        //Query builder
        // DB::table("todos")
        //     ->where('id', $todo)->update([
        //         'title' => $request->title,
        //         'description' => $request->description
        //     ]);
        $todos = Todo::find($todo);
        $todos->update([
            'title'=>$request->title,
            'description'=>$request->description
        ]);


        return redirect()->route('todos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($todo)
    {
        //Query Builder
        $todos = DB::table('todos')->where('id', $todo);
        // using Eloquent
        // $todos = Todo::find($todo);
        $todos->delete();
        return redirect()->route('todos.index');
    }
}

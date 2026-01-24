<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::latest()->paginate(10);
        return view('home', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'in:low,medium,high'
        ]);

        Todo::create([
            'title' => $request->title,
            'priority' => $request->priority ?? 'medium',
            'completed' => false
        ]);

        return redirect()->route('todos.index')
            ->with('success', 'Tarefa adicionada com sucesso!');
    }

    public function toggle(Todo $todo)
    {
        $todo->update([
            'completed' => !$todo->completed
        ]);

        return redirect()->route('todos.index')
            ->with('success', 'Status da tarefa atualizado!');
    }

    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $todo->update([
            'title' => $request->title
        ]);

        return redirect()->route('todos.index')
            ->with('success', 'Tarefa atualizada com sucesso!');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todos.index')
            ->with('success', 'Tarefa removida com sucesso!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // Nouvelle méthode pour le dashboard
    public function dashboard()
    {
        $todos = Todo::latest()->get();
        return view('todos.index', compact('todos'));
    }

    // Page Mes tâches en cards
    public function index(Request $request)
    {
        $query = Todo::query();

        // Filtre par statut
        if ($request->has('status')) {
            if ($request->status === 'completed') {
                $query->completed();
            } elseif ($request->status === 'pending') {
                $query->pending();
            }
        }

        // Filtre par priorité
        if ($request->has('priority') && $request->priority !== 'all') {
            $query->priority($request->priority);
        }

        // Recherche
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $todos = $query->latest()->get();
        
        return view('todos.tasks', compact('todos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date'
        ]);

        Todo::create($validated);

        return redirect()->back()->with('success', 'Tâche créée avec succès !');
    }

    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
            'is_completed' => 'boolean'
        ]);

        $todo->update($validated);

        return redirect()->back()->with('success', 'Tâche mise à jour !');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->back()->with('success', 'Tâche supprimée !');
    }
}
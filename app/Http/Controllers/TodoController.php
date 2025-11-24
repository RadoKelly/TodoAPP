<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function dashboard()
    {
        $todos = Auth::user()->todos()->latest()->get();
        return view('todos.index', compact('todos'));
    }

    public function index(Request $request)
    {
        $query = Auth::user()->todos();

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

        Auth::user()->todos()->create($validated);

        return redirect()->back()->with('success', 'Tâche créée avec succès !');
    }

    public function update(Request $request, Todo $todo)
    {
        // Vérifier que la tâche appartient à l'utilisateur
        if ($todo->id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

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
        // Vérifier que la tâche appartient à l'utilisateur
        if ($todo->id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        $todo->delete();

        return redirect()->back()->with('success', 'Tâche supprimée !');
    }
}
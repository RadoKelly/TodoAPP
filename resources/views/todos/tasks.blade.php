@extends('layouts.app')

@section('title', 'Mes Tâches')
@section('breadcrumb', 'Mes Tâches')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mes Tâches</h1>
            <p class="text-gray-600 mt-1">Organisez et gérez toutes vos tâches</p>
        </div>
        <button 
            onclick="document.getElementById('createModal').classList.remove('hidden')"
            class="flex items-center justify-center space-x-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span class="font-medium">Nouvelle tâche</span>
        </button>
    </div>

    <!-- Filtres et Recherche -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="GET" action="{{ route('todos.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Recherche -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">🔍 Rechercher</label>
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Rechercher une tâche..."
                    value="{{ request('search') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            <!-- Filtre Statut -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">📊 Statut</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Tous</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En cours</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terminées</option>
                </select>
            </div>

            <!-- Filtre Priorité -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">🎯 Priorité</label>
                <select name="priority" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="all">Toutes</option>
                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>🔴 Haute</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>🟡 Moyenne</option>
                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>🟢 Basse</option>
                </select>
            </div>

            <!-- Boutons -->
            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                    Filtrer
                </button>
                <a href="{{ route('todos.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition" title="Réinitialiser">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <p class="text-gray-500 text-xs font-medium">Total</p>
            <p class="text-2xl font-bold text-gray-900">{{ $todos->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <p class="text-gray-500 text-xs font-medium">En cours</p>
            <p class="text-2xl font-bold text-gray-900">{{ $todos->where('is_completed', false)->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <p class="text-gray-500 text-xs font-medium">Terminées</p>
            <p class="text-2xl font-bold text-gray-900">{{ $todos->where('is_completed', true)->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
            <p class="text-gray-500 text-xs font-medium">Urgentes</p>
            <p class="text-2xl font-bold text-gray-900">{{ $todos->where('priority', 'high')->where('is_completed', false)->count() }}</p>
        </div>
    </div>

    <!-- Tâches en Cards -->
    @if($todos->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($todos as $todo)
        <div class="bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden group {{ $todo->is_completed ? 'opacity-75' : '' }}">
            <!-- Color Bar Top -->
            <div class="h-2 
                @if($todo->priority === 'high') bg-gradient-to-r from-red-500 to-red-600
                @elseif($todo->priority === 'medium') bg-gradient-to-r from-yellow-500 to-yellow-600
                @else bg-gradient-to-r from-green-500 to-green-600
                @endif">
            </div>

            <div class="p-5">
                <!-- Header: Badge & Actions -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-2">
                        <!-- Priority Badge -->
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            @if($todo->priority === 'high') bg-red-100 text-red-800
                            @elseif($todo->priority === 'medium') bg-yellow-100 text-yellow-800
                            @else bg-green-100 text-green-800
                            @endif">
                            @if($todo->priority === 'high') 🔴 Haute
                            @elseif($todo->priority === 'medium') 🟡 Moyenne
                            @else 🟢 Basse
                            @endif
                        </span>

                        <!-- Status Badge -->
                        @if($todo->is_completed)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                            ✓ Terminée
                        </span>
                        @endif
                    </div>

                    <!-- Actions (visible on hover) -->
                    <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button 
                            onclick="editTodo({{ $todo->id }}, '{{ $todo->title }}', '{{ addslashes($todo->description) }}', '{{ $todo->priority }}', '{{ $todo->due_date?->format('Y-m-d') }}')"
                            class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition"
                            title="Modifier"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>

                        <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Supprimer cette tâche ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Supprimer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Title -->
                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 {{ $todo->is_completed ? 'line-through text-gray-500' : '' }}">
                    {{ $todo->title }}
                </h3>

                <!-- Description -->
                @if($todo->description)
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                    {{ $todo->description }}
                </p>
                @else
                <p class="text-gray-400 text-sm italic mb-4">Aucune description</p>
                @endif

                <!-- Footer -->
                <div class="pt-4 border-t border-gray-100 space-y-3">
                    <!-- Date and Time -->
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        @if($todo->due_date)
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $todo->due_date->format('d/m/Y') }}
                        </span>
                        @else
                        <span class="text-gray-400 italic">Pas de date</span>
                        @endif

                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $todo->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <!-- Complete/Uncomplete Button -->
                    <form action="{{ route('todos.update', $todo) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="title" value="{{ $todo->title }}">
                        <input type="hidden" name="priority" value="{{ $todo->priority }}">
                        <input type="hidden" name="is_completed" value="{{ $todo->is_completed ? '0' : '1' }}">
                        
                        @if($todo->is_completed)
                        <button type="submit" class="w-full flex items-center justify-center space-x-2 text-yellow-600 hover:text-yellow-700 font-medium text-sm hover:bg-yellow-50 px-4 py-2 rounded-lg transition border border-yellow-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            <span>Rouvrir</span>
                        </button>
                        @else
                        <button type="submit" class="w-full flex items-center justify-center space-x-2 text-green-600 hover:text-green-700 font-medium text-sm hover:bg-green-50 px-4 py-2 rounded-lg transition border border-green-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Marquer terminée</span>
                        </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-md p-12 text-center">
        <div class="max-w-md mx-auto">
            <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Aucune tâche trouvée</h3>
            <p class="text-gray-600 mb-6">
                @if(request()->has('search') || request()->has('status') || request()->has('priority'))
                    Aucune tâche ne correspond à vos critères de recherche.
                @else
                    Commencez par créer votre première tâche !
                @endif
            </p>
            <div class="flex justify-center space-x-3">
                @if(request()->has('search') || request()->has('status') || request()->has('priority'))
                <a href="{{ route('todos.index') }}" class="inline-flex items-center space-x-2 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span>Réinitialiser les filtres</span>
                </a>
                @endif
                <button 
                    onclick="document.getElementById('createModal').classList.remove('hidden')"
                    class="inline-flex items-center space-x-2 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Créer une tâche</span>
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal Créer -->
<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">Nouvelle tâche</h2>
                <button onclick="document.getElementById('createModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <form action="{{ route('todos.store') }}" method="POST" class="p-6">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre *</label>
                    <input type="text" name="title" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Ex: Terminer le rapport">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Ajoutez des détails..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Priorité *</label>
                    <select name="priority" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="low">🟢 Basse</option>
                        <option value="medium" selected>🟡 Moyenne</option>
                        <option value="high">🔴 Haute</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date d'échéance</label>
                    <input type="date" name="due_date" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <div class="flex space-x-3 mt-6 pt-6 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('createModal').classList.add('hidden')" class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                    Annuler
                </button>
                <button type="submit" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                    Créer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Éditer -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">Modifier la tâche</h2>
                <button onclick="document.getElementById('editModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <form id="editForm" method="POST" class="p-6">
            @csrf
            @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre *</label>
                    <input type="text" id="edit_title" name="title" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="edit_description" name="description" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Priorité *</label>
                    <select id="edit_priority" name="priority" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="low">🟢 Basse</option>
                        <option value="medium">🟡 Moyenne</option>
                        <option value="high">🔴 Haute</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date d'échéance</label>
                    <input type="date" id="edit_due_date" name="due_date" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <div class="flex space-x-3 mt-6 pt-6 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                    Annuler
                </button>
                <button type="submit" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editTodo(id, title, description, priority, dueDate) {
        document.getElementById('editForm').action = `/todos/${id}`;
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_description').value = description || '';
        document.getElementById('edit_priority').value = priority;
        document.getElementById('edit_due_date').value = dueDate || '';
        document.getElementById('editModal').classList.remove('hidden');
    }
</script>
@endsection
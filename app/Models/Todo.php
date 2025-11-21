<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
        protected $fillable = [
        'title',
        'description',
        'is_completed',
        'priority',
        'due_date'
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'due_date' => 'date'
    ];

    // Scope pour les tâches complétées
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    // Scope pour les tâches en attente
    public function scopePending($query)
    {
        return $query->where('is_completed', false);
    }

    // Scope pour filtrer par priorité
    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }
}

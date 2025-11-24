<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Todo extends Model
{
    protected $fillable = [
        'id',
        'title',
        'description',
        'is_completed',
        'priority',
        'due_date'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'client',
        'description',
        'budget',
        'status',
        'created_by',
        'owner_id',      // <-- allow mass assignment
    ];

    protected $casts = [
        'budget' => 'float',
    ];

    // Relationships
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function members()
    {
        // pivot table name assumed "project_user"
        return $this->belongsToMany(User::class, 'project_user');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Convenience accessor
    public function getTotalSpentAttribute(): float
    {
        // sum of task costs
        return (float) ($this->tasks()->sum('actual_cost') ?? 0);
    }
}

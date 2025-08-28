<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Single $fillable block (avoid re-declarations).
     */
    protected $fillable = [
        'project_id',
        'title',
        'status',
        'priority',
        'assignee_id',
        'due_date',
        'actual_cost',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }
}

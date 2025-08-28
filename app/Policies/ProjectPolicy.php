<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Project $project): bool
    {
        return $user->is_admin
            || $project->owner_id === $user->id
            || $project->members()->where('user_id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->is_admin || $project->owner_id === $user->id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->is_admin || $project->owner_id === $user->id;
    }
}

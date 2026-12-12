<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    // Any authenticated user can view the projects list.
    public function viewAny(User $user): bool
    {
        return true;
    }

    // A user can view a project only if they own it.
    public function view(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    // Any authenticated user can create projects.
    public function create(User $user): bool
    {
        return true;
    }

    // Only the project owner can update it.
    public function update(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    // Only the project owner can delete it.
    public function delete(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }
}
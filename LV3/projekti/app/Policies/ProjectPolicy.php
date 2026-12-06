<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

// Laravel sam pronalazi ovu policy za model Project (App\Policies\ProjectPolicy)
class ProjectPolicy
{
    // Projekt vide voditelj i članovi tima
    public function view(User $user, Project $project): bool
    {
        return $project->jeVoditelj($user) || $project->jeClan($user);
    }

    // Sve podatke projekta može mijenjati samo voditelj
    public function update(User $user, Project $project): bool
    {
        return $project->jeVoditelj($user);
    }

    // "Obavljene poslove" mogu mijenjati voditelj i članovi
    public function updateObavljeniPoslovi(User $user, Project $project): bool
    {
        return $project->jeVoditelj($user) || $project->jeClan($user);
    }

    public function delete(User $user, Project $project): bool
    {
        return $project->jeVoditelj($user);
    }
}
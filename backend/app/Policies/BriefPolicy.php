<?php

namespace App\Policies;

use App\Models\Brief;
use App\Models\User;

class BriefPolicy
{
    /**
     * Seul l'auteur d'un brief peut le modifier.
     */
    public function update(User $user, Brief $brief): bool
    {
        return $user->id === $brief->created_by;
    }

    /**
     * Seul l'auteur d'un brief peut le supprimer.
     */
    public function delete(User $user, Brief $brief): bool
    {
        return $user->id === $brief->created_by;
    }
}

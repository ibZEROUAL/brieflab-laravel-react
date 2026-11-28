<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Seul l'auteur d'un document peut le modifier.
     */
    public function update(User $user, Document $document): bool
    {
        return $user->id === $document->created_by;
    }

    /**
     * Seul l'auteur d'un document peut le supprimer.
     */
    public function delete(User $user, Document $document): bool
    {
        return $user->id === $document->created_by;
    }
}

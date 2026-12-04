<?php

namespace App\Policies;

use App\Models\Myuser;
use App\StatutCompte;

class InventionPolicy
{
    /**
     * Un admin peut toujours proposer une invention ;
     * un simple utilisateur doit avoir un compte validé.
     */
    public function create(Myuser $user): bool
    {
        return $user->role === 'admin' || $user->statut === StatutCompte::Valide;
    }
}

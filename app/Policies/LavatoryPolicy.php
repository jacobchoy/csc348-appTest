<?php

namespace App\Policies;

use App\Models\User;

class LavatoryPolicy
{
    // only cabin crew can override a lavatory's status
    public function update(User $user): bool
    {
        return $user->role === 'attendant';
    }
}

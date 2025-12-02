<?php

namespace App\Policies\users;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;
    /**
     * Create a new policy instance.
     */

    public function update(User $user, User $targetUserId)
    {
        return $user->id == $targetUserId->id;
    }
}

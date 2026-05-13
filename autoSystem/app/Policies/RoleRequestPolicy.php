<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RoleRequestPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [
            User::ROLE_MEMBER,
            User::ROLE_EDITOR,
            User::ROLE_AUTHOR
        ]);
    }
}

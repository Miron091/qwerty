<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Post;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;

    public function before(User $user)
    {
        if ($user->hasRole('admin')){
            return true;
        }
        return false;
    }

    public function viewAny(User $user):bool
    {
//        if ($user->hasRole('guest')){
//            return false;
//        }
//        return true;

        return in_array($user->role, [
            User::ROLE_MEMBER,
            User::ROLE_EDITOR,
            User::ROLE_AUTHOR
        ]);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [
            User::ROLE_EDITOR,
            User::ROLE_AUTHOR
        ]);
    }

    public function update(User $user, Post $post): bool
    {
        if($user->hasRole('editor')){
            return true;
        }

        return $user->id === $post->user_id;
    }

    //политика на удаление
    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }
}

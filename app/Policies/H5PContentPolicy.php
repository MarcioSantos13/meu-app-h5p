<?php

namespace App\Policies;

use Aditya\LaravelH5P\Eloquents\H5pContent;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class H5PContentPolicy
{
    use HandlesAuthorization;

    public function view(User $user, H5pContent $content): bool
    {
        return $user->id === $content->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, H5pContent $content): bool
    {
        return $user->id === $content->user_id;
    }

    public function delete(User $user, H5pContent $content): bool
    {
        return $user->id === $content->user_id;
    }
}

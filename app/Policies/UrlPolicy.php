<?php

namespace App\Policies;

use App\Models\Url;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UrlPolicy
{
    use HandlesAuthorization;

    public function update(User $user, Url $url): bool
    {
        return $url->user()->is($user);
    }

    public function delete(User $user, Url $url): bool
    {
        return $url->user()->is($user);
    }
}

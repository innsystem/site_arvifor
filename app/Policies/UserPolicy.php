<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, User $model): bool
    {
        if ($model->isProtectedAccount()) {
            return $user->is($model);
        }

        return true;
    }

    public function delete(User $user, User $model): bool
    {
        if ($model->isProtectedAccount()) {
            return $user->is($model);
        }

        return ! $user->is($model);
    }
}

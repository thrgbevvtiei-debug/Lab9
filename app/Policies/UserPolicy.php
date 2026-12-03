<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    // Перелік користувачів бачить лише адміністратор
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    // Редагувати облікові записи й ролі може лише адміністратор
    public function update(User $user, User $target): bool
    {
        return $user->hasRole('admin');
    }

    // Видаляти може адміністратор, але не самого себе
    public function delete(User $user, User $target): bool
    {
        return $user->hasRole('admin') && $user->id !== $target->id;
    }
}

<?php

namespace App\Policies;

use App\Models\Car;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CarPolicy
{
    // Каталог бачать усі, навіть гості (перевірка політикою для гостя не викликається)
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Car $car): bool
    {
        return true;
    }

    // Додавати авто можуть ролі з дозволом createCar
    public function create(User $user): bool
    {
        return $user->can('createCar');
    }

    // Редагування: будь-яке авто (updateCar) або лише власне (updateOwnCar + user_id)
    public function update(User $user, Car $car): Response
    {
        if ($user->can('updateCar')) {
            return Response::allow();
        }

        return $user->can('updateOwnCar') && $car->user_id === $user->id
            ? Response::allow()
            : Response::deny('Редагувати можна лише власні авто.');
    }

    // Видаляти може лише той, хто має дозвіл deleteCar (адміністратор)
    public function delete(User $user, Car $car): Response
    {
        return $user->can('deleteCar')
            ? Response::allow()
            : Response::deny('Видаляти авто може лише адміністратор.');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // Скидаємо кеш дозволів перед створенням
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Дозволи (окремі дії)
        $createCar    = Permission::findOrCreate('createCar', 'web');     // додавати авто
        $updateOwnCar = Permission::findOrCreate('updateOwnCar', 'web');  // редагувати лише свої авто
        $updateCar    = Permission::findOrCreate('updateCar', 'web');     // редагувати будь-які авто
        $deleteCar    = Permission::findOrCreate('deleteCar', 'web');     // видаляти авто
        $viewStats    = Permission::findOrCreate('viewStats', 'web');     // дивитись статистику

        // Клієнт: лише перегляд каталогу, дозволів немає
        $client = Role::findOrCreate('client', 'web');
        $client->syncPermissions([]);

        // Менеджер із продажу: додає авто й редагує лише власні
        $manager = Role::findOrCreate('manager', 'web');
        $manager->syncPermissions([$createCar, $updateOwnCar]);

        // Адміністратор: перелічуємо всі дозволи (пакет не підтримує успадкування ролей)
        $admin = Role::findOrCreate('admin', 'web');
        $admin->syncPermissions([
            $createCar,
            $updateOwnCar,
            $updateCar,
            $deleteCar,
            $viewStats,
        ]);
    }
}

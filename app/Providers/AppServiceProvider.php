<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.simple');

        // Глобальне правило: адміністратор проходить усі перевірки.
        // Важливо повертати null, а не false: null означає «рішення не ухвалено,
        // перевіряйте далі», а false було б остаточною забороною для всіх.
        Gate::before(function (User $user, string $ability, array $arguments = []) {
            $target = $arguments[0] ?? null;

            // Редагування й видалення користувачів лишаємо під контролем UserPolicy
            // (там заборонено видаляти самого себе)
            if ($target instanceof User && in_array($ability, ['update', 'delete'], true)) {
                return null;
            }

            return $user->hasRole('admin') ? true : null;
        });
    }
}

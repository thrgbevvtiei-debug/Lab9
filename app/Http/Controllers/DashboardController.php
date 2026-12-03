<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        // Адміністратор: загальна статистика системи
        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'user'         => $user,
                'totalCars'    => Car::count(),
                'withoutOwner' => Car::whereNull('user_id')->count(),
                'managers'     => User::role('manager')->count(),
                'clients'      => User::role('client')->count(),
                'latest'       => Car::with('owner')->latest('id')->limit(5)->get(),
            ]);
        }

        // Менеджер: лише власні авто (with/withCount, щоб не було N+1)
        if ($user->hasRole('manager')) {
            return view('cabinet.manager', [
                'user' => $user,
                'cars' => Car::query()
                    ->withTranslation()
                    ->withCount('features')
                    ->where('user_id', $user->id)
                    ->latest('id')
                    ->paginate(5),
            ]);
        }

        // Клієнт (і користувач без ролі): перегляд каталогу
        return view('cabinet.client', [
            'user'   => $user,
            'latest' => Car::query()->withTranslation()->latest('id')->limit(5)->get(),
            'total'  => Car::count(),
        ]);
    }
}

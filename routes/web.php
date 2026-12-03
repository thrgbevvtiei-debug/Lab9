<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarTranslationController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Захищені маршрути (лише для користувачів, що увійшли)
| Оголошені ПЕРЕД публічними, щоб /cars/create не збігався з /cars/{car}
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Авто: додавання, редагування, видалення.
    // Рівень маршруту: auth. Рівень запису: CarPolicy у контролері.
    Route::resource('cars', CarController::class)->except(['index', 'show']);

    // Переклади авто (редагує той, хто має право редагувати це авто)
    Route::get('cars/{car}/translations', [CarTranslationController::class, 'edit'])
        ->name('cars.translations.edit');
    Route::put('cars/{car}/translations', [CarTranslationController::class, 'update'])
        ->name('cars.translations.update');

    // Керування довідниками й блогом: менеджер або адміністратор
    Route::middleware('role:admin|manager')->group(function () {
        Route::resource('countries', CountryController::class)->except(['index', 'show']);
        Route::resource('filters', FilterController::class)->except(['show']);

        Route::get('/blog/admin', [BlogController::class, 'admin'])->name('blog.admin');
        Route::get('/blog/{blog}/tags', [BlogController::class, 'tags'])->name('blog.tags');
        Route::post('/blog/{blog}/tags', [BlogController::class, 'tagsStore'])->name('blog.tags.store');
        Route::resource('blog', BlogController::class)->except(['index', 'show']);
    });

    // Статистика відвідувань: лише за дозволом viewStats (адміністратор)
    Route::middleware('permission:viewStats')->group(function () {
        Route::get('/stats', [StatsController::class, 'pages'])->name('stats.pages');
        Route::get('/stats/detail', [StatsController::class, 'detail'])->name('stats.detail');
        Route::get('/stats/popular', [StatsController::class, 'popular'])->name('stats.popular');
    });

    // Керування користувачами та ролями: лише адміністратор
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Електронний кабінет: вміст залежить від ролі
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Профіль користувача (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Публічні маршрути (доступні всім відвідувачам)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('cars.index');
});

Route::resource('cars', CarController::class)->only(['index', 'show']);
Route::resource('countries', CountryController::class)->only(['index', 'show']);
Route::resource('blog', BlogController::class)->only(['index', 'show']);

// Маршрути входу, реєстрації та виходу
require __DIR__ . '/auth.php';

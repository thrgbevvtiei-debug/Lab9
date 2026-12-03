<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    /**
     * Поля, які можна заповнювати масово.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Поля, що приховуються під час перетворення моделі на масив або JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Перетворення типів: пароль автоматично хешується.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }
}

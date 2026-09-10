<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'full_name',
        'phone',
        'location',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at'         => 'datetime',
        'password'                  => 'hashed',
        'full_name'                 => \App\Casts\EncryptedRsa::class,
        'phone'                     => \App\Casts\EncryptedRsa::class,
        'location'                  => \App\Casts\EncryptedRsa::class,
        'two_factor_secret'         => \App\Casts\EncryptedRsa::class,
        'two_factor_confirmed_at'   => 'datetime',
        'recovery_codes'            => 'encrypted:array',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessLog extends Model
{
    /*
     * Your table uses "timestamp", not Laravel's default
     * created_at and updated_at columns.
     */
    public $timestamps = false;

    protected $table = 'access_logs';

    protected $fillable = [
        'timestamp',
        'ip',
        'url',
        'username',
        'allowed',
        'method',
        'path',
        'route_name',
        'status_code',
        'event',
        'reason',
        'user_agent',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'allowed' => 'boolean',
        'status_code' => 'integer',
    ];
}
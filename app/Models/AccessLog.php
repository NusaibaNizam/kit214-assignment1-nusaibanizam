<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessLog extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'timestamp', 'ip', 'url', 'username', 'allowed'
    ];

    protected $casts = ['timestamp' => 'datetime', 'allowed' => 'boolean'];

    public $timestamps = false;

}

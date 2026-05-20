<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CookieConsent extends Model
{
    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'choice',
    ];

    public $timestamps = false;
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'code',
        'name',
        'default_currency_code',
        'default_locale',
        'timezone',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];
}

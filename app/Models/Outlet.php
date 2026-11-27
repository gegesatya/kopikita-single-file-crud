<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Outlet extends Model
{
    protected $fillable = [
        'code',
        'name',
        'city',
        'phone',
        'address',
    ];

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }
}

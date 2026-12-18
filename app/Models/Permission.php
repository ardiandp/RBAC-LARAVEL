<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'module',
        'description',
    ];

    /**
     * Permission dimiliki banyak Role.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'permission_role'
        )->withTimestamps();
    }

    /**
     * Permission dapat digunakan oleh banyak Menu.
     */
    public function menus(): HasMany
    {
        return $this->hasMany(
            Menu::class,
            'permission_id'
        );
    }
}
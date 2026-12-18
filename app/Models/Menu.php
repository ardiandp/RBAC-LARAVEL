<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'parent_id',
        'permission_id',
        'name',
        'route_name',
        'url',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Menu memiliki parent.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            Menu::class,
            'parent_id'
        );
    }

    /**
     * Menu memiliki banyak child.
     */
    public function children(): HasMany
    {
        return $this->hasMany(
            Menu::class,
            'parent_id'
        )->orderBy('sort_order');
    }

    /**
     * Menu terhubung dengan Permission.
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(
            Permission::class,
            'permission_id'
        );
    }
}
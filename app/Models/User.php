<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Services\PermissionService;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi User dengan Role.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'role_user'
        )->withTimestamps();
    }

    /**
     * Memeriksa role user.
     */
    public function hasRole(string $role): bool
    {
        return app(PermissionService::class)
            ->hasRole($this, $role);
    }

    /**
     * Memeriksa Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return app(PermissionService::class)
            ->isSuperAdmin($this);
    }

    /**
     * Memeriksa permission user.
     */
    public function hasPermission(string $permission): bool
    {
        return app(PermissionService::class)
            ->hasPermission($this, $permission);
    }

    /**
     * Memeriksa salah satu permission.
     */
    public function hasAnyPermission(array $permissions): bool
    {
        return app(PermissionService::class)
            ->hasAnyPermission($this, $permissions);
    }

    /**
     * Memeriksa semua permission.
     */
    public function hasAllPermissions(array $permissions): bool
    {
        return app(PermissionService::class)
            ->hasAllPermissions($this, $permissions);
    }
}


<?php

namespace App\Services;

use App\Models\User;

class PermissionService
{
    /**
     * Memeriksa apakah user merupakan Super Admin.
     */
    public function isSuperAdmin(User $user): bool
    {
        return $user->roles()
            ->where('slug', 'super-admin')
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Memeriksa apakah user memiliki role tertentu.
     */
    public function hasRole(User $user, string $role): bool
    {
        return $user->roles()
            ->where('slug', $role)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Memeriksa apakah user memiliki permission.
     */
    public function hasPermission(
        User $user,
        string $permission
    ): bool {

        // Super Admin memiliki akses penuh.
        if ($this->isSuperAdmin($user)) {
            return true;
        }

        return $user->roles()
            ->where('roles.is_active', true)
            ->whereHas('permissions', function ($query) use ($permission) {

                $query->where('permissions.slug', $permission);

            })
            ->exists();
    }

    /**
     * Memeriksa beberapa permission sekaligus.
     */
    public function hasAnyPermission(
        User $user,
        array $permissions
    ): bool {

        if ($this->isSuperAdmin($user)) {
            return true;
        }

        return $user->roles()
            ->where('roles.is_active', true)
            ->whereHas('permissions', function ($query) use ($permissions) {

                $query->whereIn('permissions.slug', $permissions);

            })
            ->exists();
    }

    /**
     * Memeriksa apakah user memiliki semua permission.
     */
    public function hasAllPermissions(
        User $user,
        array $permissions
    ): bool {

        foreach ($permissions as $permission) {

            if (!$this->hasPermission($user, $permission)) {
                return false;
            }

        }

        return true;
    }
}

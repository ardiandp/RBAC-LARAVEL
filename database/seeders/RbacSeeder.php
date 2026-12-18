<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Menu;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. CREATE ROLES
        |--------------------------------------------------------------------------
        */

        $roles = [
            [
                'name' => 'Super Administrator',
                'slug' => 'super-admin',
                'description' => 'Memiliki akses penuh ke seluruh sistem.',
            ],
            [
                'name' => 'Administrator',
                'slug' => 'administrator',
                'description' => 'Mengelola aplikasi.',
            ],
            [
                'name' => 'Operator',
                'slug' => 'operator',
                'description' => 'Mengelola data operasional.',
            ],
            [
                'name' => 'Viewer',
                'slug' => 'viewer',
                'description' => 'Hanya dapat melihat data.',
            ],
        ];

        foreach ($roles as $item) {
            Role::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }


        /*
        |--------------------------------------------------------------------------
        | 2. CREATE PERMISSIONS
        |--------------------------------------------------------------------------
        */

        $modules = [
            'dashboard' => [
                'view' => 'Melihat Dashboard',
            ],

            'users' => [
                'view' => 'Melihat User',
                'create' => 'Menambah User',
                'edit' => 'Mengubah User',
                'delete' => 'Menghapus User',
            ],

            'roles' => [
                'view' => 'Melihat Role',
                'create' => 'Menambah Role',
                'edit' => 'Mengubah Role',
                'delete' => 'Menghapus Role',
            ],

            'permissions' => [
                'view' => 'Melihat Permission',
                'create' => 'Menambah Permission',
                'edit' => 'Mengubah Permission',
                'delete' => 'Menghapus Permission',
            ],

            'menus' => [
                'view' => 'Melihat Menu',
                'create' => 'Menambah Menu',
                'edit' => 'Mengubah Menu',
                'delete' => 'Menghapus Menu',
            ],

            'profile' => [
                'view' => 'Melihat Profil',
                'edit' => 'Mengubah Profil',
            ],
        ];

        foreach ($modules as $module => $actions) {

            foreach ($actions as $action => $name) {

                Permission::updateOrCreate(
                    [
                        'slug' => $module . '.' . $action,
                    ],
                    [
                        'name' => $name,
                        'module' => $module,
                        'description' => $name,
                    ]
                );

            }
        }


        /*
        |--------------------------------------------------------------------------
        | 3. ASSIGN PERMISSIONS TO ROLES
        |--------------------------------------------------------------------------
        */

        $administrator = Role::where(
            'slug',
            'administrator'
        )->firstOrFail();

        $operator = Role::where(
            'slug',
            'operator'
        )->firstOrFail();

        $viewer = Role::where(
            'slug',
            'viewer'
        )->firstOrFail();


        // Administrator mendapat semua permission.
        $administrator->permissions()->sync(
            Permission::pluck('id')->all()
        );


        // Operator hanya memiliki akses operasional.
        $operator->permissions()->sync(
            Permission::whereIn('slug', [
                'dashboard.view',
                'users.view',
                'profile.view',
                'profile.edit',
            ])->pluck('id')->all()
        );


        // Viewer hanya dapat melihat dashboard dan profil.
        $viewer->permissions()->sync(
            Permission::whereIn('slug', [
                'dashboard.view',
                'profile.view',
            ])->pluck('id')->all()
        );


        // Super Admin menggunakan bypass.
        // Tidak perlu menyimpan seluruh permission.


    
        /*
        |--------------------------------------------------------------------------
        | 4. ASSIGN ROLES TO USERS
        |--------------------------------------------------------------------------
        */

        $userRoles = [
            'admin@irnisdev.com' => 'super-admin',

            'administrator@irnisdev.com' => 'administrator',

            'operator@irnisdev.com' => 'operator',

            'viewer@irnisdev.com' => 'viewer',
        ];

        foreach ($userRoles as $email => $roleSlug) {

            $user = User::where('email', $email)->first();

            $role = Role::where('slug', $roleSlug)->first();

            if ($user && $role) {

                $user->roles()->sync([
                    $role->id,
                ]);

            }
        }



        /*
        |--------------------------------------------------------------------------
        | 5. CREATE INITIAL MENUS
        |--------------------------------------------------------------------------
        */

        $dashboardPermission = Permission::where(
            'slug',
            'dashboard.view'
        )->firstOrFail();

        $usersPermission = Permission::where(
            'slug',
            'users.view'
        )->firstOrFail();

        $rolesPermission = Permission::where(
            'slug',
            'roles.view'
        )->firstOrFail();

        $permissionsPermission = Permission::where(
            'slug',
            'permissions.view'
        )->firstOrFail();

        $menusPermission = Permission::where(
            'slug',
            'menus.view'
        )->firstOrFail();


        // Dashboard
        Menu::updateOrCreate(
            ['name' => 'Dashboard', 'parent_id' => null],
            [
                'permission_id' => $dashboardPermission->id,
                'route_name' => 'dashboard',
                'icon' => 'bi bi-speedometer2',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );


        // Parent Master Data
        $master = Menu::updateOrCreate(
            ['name' => 'Master Data', 'parent_id' => null],
            [
                'permission_id' => null,
                'route_name' => null,
                'icon' => 'bi bi-folder',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );


        // Submenu Users
        Menu::updateOrCreate(
            [
                'name' => 'Data User',
                'parent_id' => $master->id,
            ],
            [
                'permission_id' => $usersPermission->id,
                'route_name' => null,
                'icon' => 'bi bi-people',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );


        // Submenu Roles
        Menu::updateOrCreate(
            [
                'name' => 'Data Role',
                'parent_id' => $master->id,
            ],
            [
                'permission_id' => $rolesPermission->id,
                'route_name' => null,
                'icon' => 'bi bi-shield-lock',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );


        // Submenu Permissions
        Menu::updateOrCreate(
            [
                'name' => 'Data Permission',
                'parent_id' => $master->id,
            ],
            [
                'permission_id' => $permissionsPermission->id,
                'route_name' => null,
                'icon' => 'bi bi-key',
                'sort_order' => 3,
                'is_active' => true,
            ]
        );


        // Menu Management
        Menu::updateOrCreate(
            ['name' => 'Menu Management', 'parent_id' => null],
            [
                'permission_id' => $menusPermission->id,
                'route_name' => null,
                'icon' => 'bi bi-list-ul',
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

    }
}

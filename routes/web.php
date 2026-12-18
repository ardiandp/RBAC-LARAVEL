
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;

/*
|--------------------------------------------------------------------------
| ROOT ROUTE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');

});


/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

});


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');


// Role Management
Route::prefix('roles')->name('roles.')->group(function () {

    Route::get('/', [RoleController::class, 'index'])
        ->middleware('permission:roles.view')
        ->name('index');

    Route::get('/create', [RoleController::class, 'create'])
        ->middleware('permission:roles.create')
        ->name('create');

    Route::post('/', [RoleController::class, 'store'])
        ->middleware('permission:roles.create')
        ->name('store');

    Route::get('/{role}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:roles.edit')
        ->name('edit');

    Route::put('/{role}', [RoleController::class, 'update'])
        ->middleware('permission:roles.edit')
        ->name('update');

    Route::delete('/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:roles.delete')
        ->name('destroy');

});


});


/*
|--------------------------------------------------------------------------
| RBAC TEST ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('rbac-test')
    ->name('rbac-test.')
    ->group(function () {

        // Permission: users.view
        Route::get('/users', function () {

            return 'Berhasil mengakses halaman Users';

        })->middleware('permission:users.view')
          ->name('users');


        // Permission: users.create
        Route::get('/users/create', function () {

            return 'Berhasil mengakses halaman Create User';

        })->middleware('permission:users.create')
          ->name('users.create');


        // Role: administrator atau Super Admin bypass
        Route::get('/admin', function () {

            return 'Berhasil mengakses halaman Administrator';

        })->middleware('role:administrator')
          ->name('admin');


        // Memerlukan kedua permission
        Route::get('/user-management', function () {

            return 'Berhasil mengakses User Management';

        })->middleware([
            'permission:users.view',
            'permission:users.create',
        ])->name('user-management');

    });

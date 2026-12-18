
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        $user = $request->user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        // Super Admin boleh melewati pemeriksaan role.
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Minimal salah satu role harus cocok.
        if (!$user->roles()
            ->where('roles.is_active', true)
            ->whereIn('roles.slug', $roles)
            ->exists()) {

            abort(403, 'Role Anda tidak memiliki akses.');

        }

        return $next($request);
    }
}

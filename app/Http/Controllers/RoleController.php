
<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])
            ->orderBy('name')
            ->paginate(10);

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:roles,slug'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        Role::create($validated);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        // Slug Super Admin tidak boleh diubah.
        $slugRule = $role->slug === 'super-admin'
            ? ['required', 'in:super-admin']
            : [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('roles', 'slug')->ignore($role->id),
            ];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => $slugRule,
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        // Super Admin harus selalu aktif.
        if ($role->slug === 'super-admin') {
            $validated['is_active'] = true;
        }

        $role->update($validated);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        // Lindungi role Super Administrator.
        if ($role->slug === 'super-admin') {
            return back()->with(
                'error',
                'Role Super Administrator tidak boleh dihapus.'
            );
        }

        // Role yang masih digunakan user tidak boleh dihapus.
        if ($role->users()->exists()) {
            return back()->with(
                'error',
                'Role tidak dapat dihapus karena masih digunakan oleh user.'
            );
        }

        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}

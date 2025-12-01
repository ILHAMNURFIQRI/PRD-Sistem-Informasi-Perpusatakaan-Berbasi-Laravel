<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of roles.
     * Menampilkan daftar role (PRD 4.8)
     */
    public function index()
    {
        $roles = Role::with(['permissions', 'users'])->get();
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah digunakan.',
            'permissions.*.exists' => 'Permission tidak valid.',
        ]);

        $role = Role::create(['name' => $validated['name']]);

        if (isset($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        $role->load(['permissions', 'users']);
        return view('admin.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified role.
     * Tampilkan form edit nama Role dan semua permissions sebagai checkbox (PRD 4.8)
     */
    public function edit(Role $role)
    {
        $role->load('permissions');
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        
        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified role in storage.
     * Admin update nama Role dan syncPermissions (PRD 4.8)
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah digunakan.',
            'permissions.*.exists' => 'Permission tidak valid.',
        ]);

        // Update nama role
        $role->update(['name' => $validated['name']]);

        // Sync permissions - hapus yang lama, assign yang baru (PRD 4.8)
        if (isset($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        } else {
            // Jika tidak ada permissions dipilih, hapus semua
            $role->syncPermissions([]);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        try {
            // Prevent deleting default roles
            if (in_array($role->name, ['Admin', 'Petugas', 'Mahasiswa'])) {
                return redirect()->route('admin.roles.index')
                    ->with('error', 'Role default tidak dapat dihapus.');
            }

            // Check if role is assigned to any user
            if ($role->users()->count() > 0) {
                return redirect()->route('admin.roles.index')
                    ->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh user.');
            }

            $role->delete();

            return redirect()->route('admin.roles.index')
                ->with('success', 'Role berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Role tidak dapat dihapus.');
        }
    }
}

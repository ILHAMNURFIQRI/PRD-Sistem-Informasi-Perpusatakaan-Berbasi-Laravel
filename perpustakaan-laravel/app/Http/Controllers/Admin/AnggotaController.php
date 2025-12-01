<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     * Filter by role Mahasiswa atau Petugas
     */
    public function index(Request $request)
    {
        $query = User::with('roles');

        // Filter by role
        if ($request->has('role') && $request->role != '') {
            $query->role($request->role);
        } else {
            // Default: tampilkan Mahasiswa dan Petugas saja (bukan Admin)
            $query->whereHas('roles', function ($q) {
                $q->whereIn('name', ['Mahasiswa', 'Petugas']);
            });
        }

        // Search by name, email, or nim
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('nim', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(10);
        $roles = Role::whereIn('name', ['Mahasiswa', 'Petugas'])->get();

        return view('admin.anggota.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     * Form untuk Admin menambah anggota manual (PRD 4.4)
     */
    public function create()
    {
        $roles = Role::whereIn('name', ['Mahasiswa', 'Petugas'])->get();
        return view('admin.anggota.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     * Admin menambah anggota manual (PRD 4.4)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'nim' => 'nullable|string|max:20|unique:users,nim',
            'program_studi' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
            'role' => 'required|exists:roles,name',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'role.required' => 'Role wajib dipilih.',
            'role.exists' => 'Role tidak valid.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'nim' => $validated['nim'],
            'program_studi' => $validated['program_studi'],
            'kontak' => $validated['kontak'],
            'status' => $validated['status'],
        ]);

        // Assign role
        $user->assignRole($validated['role']);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $anggotum)
    {
        $anggotum->load('roles');
        return view('admin.anggota.show', compact('anggotum'));
    }

    /**
     * Show the form for editing the specified resource.
     * Form untuk Admin update profil dan status (PRD 4.4)
     */
    public function edit(User $anggotum)
    {
        $anggotum->load('roles');
        $roles = Role::whereIn('name', ['Mahasiswa', 'Petugas'])->get();
        return view('admin.anggota.edit', compact('anggotum', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     * Admin update profil dan mengubah status (PRD 4.4)
     */
    public function update(Request $request, User $anggotum)
    {
        // Treat empty password fields as not provided to avoid false "confirmed" errors
        if (!$request->filled('password')) {
            $request->request->remove('password');
            $request->request->remove('password_confirmation');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $anggotum->id,
            'password' => 'sometimes|nullable|string|min:8|confirmed',
            'nim' => 'nullable|string|max:20|unique:users,nim,' . $anggotum->id,
            'program_studi' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'roles.required' => 'Minimal satu role harus dipilih.',
            'roles.*.exists' => 'Role tidak valid.',
        ]);

        // Update user data
        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nim' => $validated['nim'],
            'program_studi' => $validated['program_studi'],
            'kontak' => $validated['kontak'],
            'status' => $validated['status'],
        ];

        // Update password only if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $anggotum->update($updateData);

        // Sync roles (remove old, assign new)
        $anggotum->syncRoles($validated['roles']);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $anggotum)
    {
        try {
            // Prevent deleting admin
            if ($anggotum->hasRole('Admin')) {
                return redirect()->route('admin.anggota.index')
                    ->with('error', 'Admin tidak dapat dihapus.');
            }

            $anggotum->delete();

            return redirect()->route('admin.anggota.index')
                ->with('success', 'Anggota berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena masih memiliki data terkait.');
        }
    }
}

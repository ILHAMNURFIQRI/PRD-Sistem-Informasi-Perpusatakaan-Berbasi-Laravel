<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Artisan;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Reset cached roles and permissions
        Artisan::call('permission:cache-reset');

        // 2. Create permissions
        $permissions = [
            'manage_books',           // Kelola buku (CRUD)
            'manage_transactions',    // Kelola transaksi peminjaman
            'manage_users',           // Kelola user
            'manage_roles',           // Kelola roles & permissions
            'request_loans',          // Ajukan peminjaman
            'view_reports',           // Lihat laporan
            'manage_categories',      // Kelola kategori buku
            'manage_publishers',      // Kelola penerbit
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 3. Create roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $petugasRole = Role::firstOrCreate(['name' => 'Petugas']);
        $mahasiswaRole = Role::firstOrCreate(['name' => 'Mahasiswa']);

        // 4. Assign permissions to Petugas (PRD 2.2)
        $petugasRole->givePermissionTo([
            'manage_books',
            'manage_transactions',
            'manage_categories',
            'manage_publishers',
            'view_reports',
        ]);

        // 5. Assign permissions to Mahasiswa
        $mahasiswaRole->givePermissionTo([
            'request_loans',
        ]);

        // 6. Assign ALL permissions to Admin
        $adminRole->givePermissionTo(Permission::all());

        $this->command->info('Roles and permissions seeded successfully!');
    }
}

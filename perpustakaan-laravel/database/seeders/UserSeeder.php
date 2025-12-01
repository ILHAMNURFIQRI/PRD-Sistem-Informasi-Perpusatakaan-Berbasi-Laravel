<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User Admin
        $admin = new \App\Models\User;
        $admin->name = 'Admin Sistem';
        $admin->email = 'admin@admin.com';
        $admin->password = bcrypt('password'); // Ganti 'password' jika mau
        $admin->email_verified_at = now(); // Langsung verifikasi emailnya
        $admin->status = 'aktif';
        $admin->save();
        $admin->assignRole('Admin');

        $this->command->info('User Admin berhasil dibuat: admin@admin.com');

        // User Petugas
        $petugas = \App\Models\User::create([
            'name' => 'Petugas Satu',
            'email' => 'petugas@petugas.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'status' => 'aktif'
        ]);

        $petugas->assignRole('Petugas');

        $this->command->info('User Petugas berhasil dibuat: petugas@petugas.com');

        // User Mahasiswa (contoh)
        $mahasiswa = \App\Models\User::create([
            'name' => 'Mahasiswa Satu',
            'email' => 'mahasiswa@mahasiswa.com',
            'password' => bcrypt('password'),
            'nim' => '2021001',
            'program_studi' => 'Teknik Informatika',
            'kontak' => '081234567890',
            'email_verified_at' => now(),
            'status' => 'aktif'
        ]);

        $mahasiswa->assignRole('Mahasiswa');

        $this->command->info('User Mahasiswa berhasil dibuat: mahasiswa@mahasiswa.com');
        $this->command->info('Semua user berhasil di-seed! Password default: password');
    }
}

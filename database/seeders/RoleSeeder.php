<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $roles = [
            'super-admin',
            'admin-prodi',
            'pl',
            'dosen',
            'mahasiswa'
        ];

        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }

        // Assign super-admin role to the first user
        $user = User::first();
        if ($user) {
            $user->assignRole('super-admin');
        }

        // Create sample users for each role
        $this->createSampleUsers();
    }

    private function createSampleUsers(): void
    {
        $users = [
            [
                'name' => 'Admin Prodi TI',
                'email' => 'adminprodi@pklist.test',
                'password' => bcrypt('password123'),
                'role' => 'admin-prodi'
            ],
            [
                'name' => 'Pembimbing Lapangan A',
                'email' => 'pl@pklist.test',
                'password' => bcrypt('password123'),
                'role' => 'pl'
            ],
            [
                'name' => 'Dosen Pembimbing B',
                'email' => 'dosen@pklist.test',
                'password' => bcrypt('password123'),
                'role' => 'dosen'
            ],
            [
                'name' => 'Mahasiswa Contoh',
                'email' => 'mahasiswa@pklist.test',
                'password' => bcrypt('password123'),
                'role' => 'mahasiswa'
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => $userData['password'],
            ]);
            $user->assignRole($userData['role']);
        }
    }
}
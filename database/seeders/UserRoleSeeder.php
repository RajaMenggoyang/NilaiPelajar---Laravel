<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Kepala Sekolah',
                'email' => 'kepsek@gmail.com',
                'password' => bcrypt('password'),
                'role' => 'kepsek',
            ],
            [
                'name' => 'Guru Pengajar',
                'email' => 'guru@gmail.com',
                'password' => bcrypt('password'),
                'role' => 'guru',
            ],
            [
                'name' => 'Wakil Kepala Sekolah',
                'email' => 'wakil@gmail.com',
                'password' => bcrypt('password'),
                'role' => 'wakil',
            ],
        ];

        foreach ($users as $userData) {
            \App\Models\User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}

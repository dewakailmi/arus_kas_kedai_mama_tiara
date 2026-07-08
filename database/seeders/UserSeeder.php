<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@kedaimamatiara.com'],
            [
                'name' => 'Pemilik Kedai Mama Tiara',
                // Hash ini sama seperti yang ada di SQL dump (bcrypt untuk "password")
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'role' => User::ROLE_OWNER,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@kedaimamatiara.com'],
            [
                'name' => 'Staff Administrasi',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'role' => User::ROLE_STAFF,
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun Admin awal ZuraBooks.
     */
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        // Memastikan password Admin sudah diatur.
        if (blank($password)) {
            throw new RuntimeException(
                'ADMIN_PASSWORD belum diatur di file .env.'
            );
        }

        // Membuat akun Admin jika belum tersedia.
        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator ZuraBooks',
                'password' => $password,
            ]
        );
    }
}
<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Jalankan CategorySeeder (WAJIB PERTAMA)
        $this->call(CategorySeeder::class);

        // 2. Buat User Role Khusus (Superadmin & Librarian)
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@perpus.test',
            'password' => bcrypt('password'), // password = 'password'
            'role' => 'superadmin',
            'email_verified_at' => now(),
        ]);
        User::create([
            'name' => 'Pustakawan',
            'email' => 'librarian@perpus.test',
            'password' => bcrypt('password'), // password = 'password'
            'role' => 'librarian',
            'email_verified_at' => now(),
        ]);

        // 3. Buat 10 User 'member' menggunakan factory
        User::factory(10)->create();

        // 4. Buat 50 Buku menggunakan factory (setelah Kategori ada)
        \App\Models\Book::factory(50)->create();
    }
}

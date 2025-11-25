<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // <-- TAMBAHKAN INI

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Matikan dulu pengecekan foreign key
        Schema::disableForeignKeyConstraints();

        // Kosongkan tabel
        DB::table('categories')->truncate();

        // Hidupkan lagi pengecekan foreign key
        Schema::enableForeignKeyConstraints();

        // Buat data baru
        Category::create(['name' => 'Fiksi Ilmiah', 'slug' => 'fiksi-ilmiah']);
        Category::create(['name' => 'Bisnis & Ekonomi', 'slug' => 'bisnis-ekonomi']);
        Category::create(['name' => 'Pengembangan Diri', 'slug' => 'pengembangan-diri']);
        Category::create(['name' => 'Komputer & Teknologi', 'slug' => 'komputer-teknologi']);
        Category::create(['name' => 'Sejarah', 'slug' => 'sejarah']);
    }
}
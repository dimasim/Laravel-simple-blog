<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            PostSeeder::class,
            // Anda bisa menambahkan seeder lain di sini, misal UserSeeder::class
        ]);
        // Hapus semua data di tabel posts sebelum mengisi ulang (opsional)
        // Post::truncate();

        // // Buat 10 data postingan palsu
        // Post::factory(10)->create();


        
    }
}

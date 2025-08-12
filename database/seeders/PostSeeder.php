<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// file: database/seeders/PostSeeder.php

use App\Models\Post;
use Illuminate\Support\Facades\File; // Import fasad File

class PostSeeder extends Seeder
{
    public function run()
    {
        // 1. Baca file JSON
        $json = File::get('database/data/posts.json');

        // 2. Decode JSON menjadi array
        $posts = json_decode($json);

        // 3. Loop melalui setiap data dan masukkan ke database
        foreach ($posts as $post) {
            Post::create([
                'title' => $post->title,
                'body' => $post->body
            ]);
        }
    }
}

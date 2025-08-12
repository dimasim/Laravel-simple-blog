<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    // file: database/factories/PostFactory.php
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(mt_rand(2, 5)), // Membuat judul acak 2-5 kata
            'body' => $this->faker->paragraph(mt_rand(5, 10)) // Membuat paragraf acak 5-10 kalimat
        ];
    }
}

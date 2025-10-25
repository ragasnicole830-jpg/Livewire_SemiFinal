<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Postss;
use Faker\Factory as Faker;

class PostsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        foreach (range(1,15) as $i) {
            Postss::create([
                'title' => $faker->sentence(6),
                'content' => $faker->paragraph(3),
                'archived' => $faker->boolean(30),
            ]);
        }
    }
}
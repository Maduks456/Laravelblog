<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::create([
            "content" =>"Kora kari",
        ]);
         Post::create([
            "content" =>"Pavasaris",
        ]);
         Post::create([
            "content" =>"School",
        ]);
    }
}

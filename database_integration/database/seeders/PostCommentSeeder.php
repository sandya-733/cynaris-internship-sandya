<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Comment;

class PostCommentSeeder extends Seeder
{
    public function run(): void
    {
        Post::factory(20)->create()->each(function ($post) {
            Comment::factory(3)->create([
                'post_id' => $post->id,
            ]);
        });
    }
}
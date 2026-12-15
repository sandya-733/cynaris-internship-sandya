<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'comment' => fake()->sentence(),
            'post_id' => \App\Models\Post::factory(),
        ];
    }
}
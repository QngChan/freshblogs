<?php

namespace Database\Factories;

use App\Models\CommentModerationAttempt;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommentModerationAttempt>
 */
class CommentModerationAttemptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'post_id' => Post::factory(),
            'body' => fake()->sentence(),
            'matched_categories' => ['Küfür ve argo'],
            'status' => 'pending',
        ];
    }
}

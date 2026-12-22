<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WebPushSubscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WebPushSubscription>
 */
class WebPushSubscriptionFactory extends Factory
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
            'endpoint' => fake()->unique()->url(),
            'endpoint_hash' => fn (array $attributes): string => hash('sha256', $attributes['endpoint']),
            'public_key' => fake()->sha256(),
            'auth_token' => fake()->sha256(),
            'content_encoding' => 'aesgcm',
        ];
    }
}

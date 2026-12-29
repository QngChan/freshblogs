<?php

namespace Database\Factories;

use App\Models\ExceptionLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExceptionLog>
 */
class ExceptionLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'level' => 'error',
            'status' => 'open',
            'exception' => 'RuntimeException',
            'message' => fake()->sentence(),
            'file' => base_path('app/Http/Controllers/Controller.php'),
            'line' => 1,
            'trace' => fake()->paragraph(),
            'method' => 'GET',
            'url' => fake()->url(),
            'environment' => 'testing',
        ];
    }
}

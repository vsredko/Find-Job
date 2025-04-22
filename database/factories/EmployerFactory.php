<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employer>
 */
class EmployerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $seed = rand(0, 10000);

        return [
            'name' => fake()->company,
            'logo' => "https://picsum.photos/seed/$seed/300",
//            'logo' => "https://via.assets.so/album.png?id=$seed&w=300&h=300",
            'user_id' => User::factory(),
        ];
    }
}

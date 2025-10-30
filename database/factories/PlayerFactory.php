<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Player>
 */
class PlayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $password = fake()->password();
        return [
            // "id"=>fake()->unique(),
            "username"=>fake()->name(),
            "email"=>fake()->email(),
            "level"=>fake()->randomNumber(),
            "password"=>Hash::make($password),
            "token"=>Str::random(10)
        ];
    }
}

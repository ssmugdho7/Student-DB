<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SocialAccount>
 */
class SocialAccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                'linkedin' => 'https://linkedin.com/in/' . fake()->slug(),
                'facebook' => 'https://facebook.com/' . fake()->userName(),
                'github' => 'https://github.com/' . fake()->slug(),
        ];
    }
}

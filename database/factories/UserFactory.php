<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Define the allowed enum values for status
        $status_values = ['studying', 'passed'];

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'department' => fake()->randomElement(['Computer Science', 'Electrical Engineering', 'Physics', 'Mathematics']),
            'university' => fake()->randomElement(['MIT', 'Stanford', 'Oxford', 'Cambridge']),
            // FIX: Removed the extra trailing comma after fake()->randomElement(...)
            'status' => fake()->randomElement($status_values), // Picks one of the defined ENUM values
            
            // FIX: Re-adding json_encode() to convert the array to a string 
            // for insertion into the database TEXT column.
            'skills' => json_encode(fake()->randomElements(['Laravel', 'React', 'Vue', 'SQL', 'PHP', 'Python', 'Tailwind CSS', 'Docker'], rand(3, 7), true)),
            
            'image' => null,
            'date_of_birth' => fake()->dateTimeBetween('-25 years', '-18 years')->format('Y-m-d'),
            'joining_year' => fake()->numberBetween(2018, 2024),
          
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_name' => fake()->catchPhrase() . ' ' . fake()->word() . ' App',
            // FIX: Using fake()->text() or implode(fake()->paragraphs()) ensures a reliable string.
            // Using paragraphs(3, true) returns a string, but sometimes Faker objects
            // interact oddly in the factory array context. text() is safer.
            'description' => fake()->text(250),
            
            // This correctly returns a PHP array, which is necessary because the Project model 
            // has 'languages' => 'array' in $casts, and the migration has $table->json('languages').
            'languagess' => fake()->randomElements(['PHP', 'JavaScript', 'HTML', 'CSS', 'Python', 'C++', 'Go'], rand(1, 4)),
            
            'github_repo' => 'https://github.com/' . fake()->userName() . '/' . fake()->slug(),
            'project_image' => null, // Optional in your migration, set to null
        ];
    }
}

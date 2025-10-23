<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Project;
use App\Models\SocialAccount;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
public function run(): void
{
    User::factory(10)
        ->create()
        ->each(function (User $user) {
            // Create one SocialAccount per User
            SocialAccount::factory()
                ->when(fake()->boolean(5), fn ($factory) => $factory->withoutGithub())
                ->for($user)
                ->create();

            // Create 1–3 Projects per User
            Project::factory(rand(1, 3))
                ->for($user)
                ->create();
        });
}

}

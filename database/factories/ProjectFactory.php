<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Project> */
class ProjectFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['title' => fake()->sentence(3), 'description' => fake()->paragraph(), 'category' => 'Web', 'technologies' => ['Vue'], 'is_published' => true, 'is_featured' => false];
    }
}

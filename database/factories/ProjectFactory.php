<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => $this->faker->sentence(),
            'content' => $this->faker->paragraphs(2, true),
            'status' => $this->faker->randomElement(['Aktif', 'Segera Hadir', 'Arsip']),
            'target_url' => $this->faker->optional()->url(),
            'views' => $this->faker->numberBetween(0, 500),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'slug' => Str::slug(fake()->unique()->sentence(6)),
            'short_desc' => fake()->paragraph(2),
            'long_desc' => fake()->paragraph(10),
            'status' => fake()->boolean(),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Design>
 */
class DesignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        
        'category_id' => \App\Models\Category::factory(), 
        'title' => fake()->words(3, true) . ' Design', 
        'image' => 'designs/demo-' . fake()->numberBetween(1, 10) . '.jpg',
        'description' => fake()->paragraph(), 
        'views_count' => fake()->numberBetween(0, 1000), 
    ];
    }
}

<?php

namespace Database\Factories;

use App\Models\category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\books>
 */
class booksFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name_books'=>$this->faker->sentence(3),
            'athor_name'=>$this->faker->name(),
            'Publication_date'=>$this->faker->date(),
            'Cover'=>$this->faker->imageUrl(640, 480, 'books'),
            'category_id'=>category::inRandomOrder()->first()?->id ?? category::factory(),
        ];
    }
}

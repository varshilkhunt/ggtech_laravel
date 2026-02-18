<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition()
    {
        return [
            'name'        => $this->faker->words(3, true),
            'price'       => $this->faker->numberBetween(500, 5000),
            'category_id' => $this->faker->numberBetween(1, 5),

            'image' => 'https://picsum.photos/seed/' . rand(1, 999) . '/400/400',
        ];
    }
}

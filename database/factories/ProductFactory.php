<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function configure(): static
    {
        return $this->afterCreating(function (Product $product) {
            if ($product->categories()->doesntExist()) {
                $product->categories()->attach(Category::factory()->create());
            }
        });
    }

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'price' => fake()->randomFloat(2, 100, 50000),
            'description' => fake()->sentence(12),
            'image_path' => null,
        ];
    }
}

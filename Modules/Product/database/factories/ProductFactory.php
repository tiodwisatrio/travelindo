<?php

namespace Modules\Product\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Product\Models\Product;

class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nama_product' => fake()->words(3, true),
            'deskripsi_product' => fake()->sentence(),
            'harga_product' => fake()->numberBetween(50000, 500000),
            'image_product' => null,
            'tipe_product' => null,
            'urutan' => fake()->numberBetween(1, 10),
            'status' => 1,
        ];
    }
}

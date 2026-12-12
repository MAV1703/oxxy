<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductPurchase;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductPurchase>
 */
class ProductPurchaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'yookassa_payment_id' => 'payment-'.fake()->uuid(),
            'status' => 'succeeded',
            'amount' => fake()->numberBetween(100, 5000),
        ];
    }
}

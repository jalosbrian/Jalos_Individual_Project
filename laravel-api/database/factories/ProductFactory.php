<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Builds fake Product rows for seeding and testing.
 * For CupTrack, each product is a coffee order.
 *
 * @extends Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * The default values of one fake product.
     */
    public function definition(): array
    {
        return [
            // A random coffee drink as the product name
            'product'     => fake()->randomElement([
                'Caramel Latte',
                'Americano',
                'Spanish Latte',
                'Cappuccino',
                'Mocha',
                'Flat White',
                'Espresso',
                'Vanilla Cold Brew',
                'Hazelnut Macchiato',
                'Kapeng Barako',
            ]),
            // Size, milk and extras for the order
            'description' => fake()->randomElement(['Small', 'Medium', 'Large'])
                . ', '
                . fake()->randomElement(['hot', 'iced'])
                . ', '
                . fake()->randomElement([
                    'regular sugar',
                    'less sugar',
                    'no sugar',
                    'extra shot',
                    'oat milk',
                ]),
            // One of the four allowed status codes
            'status'      => fake()->randomElement(['A', 'C', 'H', 'X']),
            // Creates a user for the product unless one is supplied
            'user_id'     => User::factory(),
        ];
    }
}
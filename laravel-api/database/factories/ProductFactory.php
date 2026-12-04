<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product' => fake()->randomElement([
                'Spanish Latte',
                'Caramel Latte',
                'Vanilla Latte',
                'Hazelnut Latte',
                'Matcha Espresso Latte',
                'Salted Caramel Latte',
                'Brown Sugar Latte',
                'Honey Latte',
                'Coconut Latte',
                'Classic Cafe Latte',
                'Hot Americano',
                'Iced Americano',
                'Cappuccino',
                'Classic Espresso',
                'Double Espresso',
                'Flat White',
                'Caramel Macchiato',
                'Hazelnut Macchiato',
                'Dark Chocolate Mocha',
                'White Chocolate Mocha',
                'Classic Cold Brew',
                'Vanilla Cold Brew',
                'Caramel Cold Brew',
                'Vietnamese Coffee',
                'Kapeng Barako',
                'Sagada Coffee',
                'Benguet Coffee',
                'Caramel Coffee Frappe',
                'Mocha Coffee Frappe',
                'Cookies and Cream Coffee Frappe',
            ]),

            'description' => 'Size: ' .
                fake()->randomElement([
                    'Small',
                    'Medium',
                    'Large',
                ]) .

                ' | Temperature: ' .
                fake()->randomElement([
                    'Hot',
                    'Iced',
                ]) .

                ' | Sugar Level: ' .
                fake()->randomElement([
                    '0%',
                    '25%',
                    '50%',
                    '75%',
                    '100%',
                ]) .

                ' | Milk: ' .
                fake()->randomElement([
                    'Fresh Milk',
                    'Oat Milk',
                    'Almond Milk',
                    'No Milk',
                ]) .

                ' | Add-ons: ' .
                fake()->randomElement([
                    'None',
                    'Extra Espresso Shot',
                    'Caramel Syrup',
                    'Vanilla Syrup',
                    'Whipped Cream',
                ]),

            'status' => fake()->randomElement([
                'A',
                'C',
                'H',
                'X',
            ]),

            'user_id' => User::factory(),
        ];
    }
}

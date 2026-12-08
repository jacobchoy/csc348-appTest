<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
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
            'content' => fake()->randomElement([
                'Anyone else watching the new film on the entertainment screen? The ending is wild.',
                'Would anyone in a window seat swap for an aisle seat? I keep needing to stand up.',
                'Does anyone know if the wifi works over the ocean?',
                'The chicken pasta was actually really good today.',
                'Just saw the most amazing view of the mountains on the left side!',
                'Is it just me or is it really cold in rows 20 to 25?',
                'First time flying long haul, any tips for sleeping?',
                'Lost a blue scarf somewhere near row 14, let me know if you see it.',
                'Turbulence was rough for a bit there, glad it has calmed down.',
                'Happy to swap my middle seat if a family wants to sit together.',
            ]),
            'created_at' => fake()->dateTimeBetween('-6 hours'),
            'category' => fake()->randomElement(['announcement', 'general', 'seat_swap']),
            'image_path' => null,
        ];
    }
}

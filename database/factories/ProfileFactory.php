<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'bio' => fake()->randomElement([
                'Heading home for the holidays.',
                'Travelling for work, again.',
                'First trip abroad, very excited!',
                'Frequent flyer, always pick the aisle seat.',
                'Visiting family I have not seen in years.',
                'On my way to a conference.',
            ]),
        ];
    }
}

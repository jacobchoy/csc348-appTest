<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'body' => fake()->randomElement([
                'Same here!',
                'Thanks for the tip.',
                'I can help with that, I am in 22C.',
                'Totally agree.',
                'Ask the crew, they were really helpful earlier.',
                'Ha, I noticed that too.',
                'Not sure, but let me know if you find out!',
                'There was a bit of a queue earlier.',
            ]),
        ];
    }
}

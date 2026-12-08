<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Lavatory;
use App\Models\LavatoryLog;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use App\Notifications\NewComment;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // the two demo accounts, both on a real flight so the flight card shows live data
        $passenger = User::factory()->create([
            'name' => 'Alex Passenger',
            'email' => 'passenger@test.test',
            'password' => Hash::make('123'),
            'role' => 'passenger',
            'flight_number' => config('services.flight_data.demo_flight'),
            'seat_number' => '14A',
        ]);

        $attendant = User::factory()->create([
            'name' => 'Sam Attendant',
            'email' => 'attendant@test.test',
            'password' => Hash::make('123'),
            'role' => 'attendant',
            'flight_number' => config('services.flight_data.demo_flight'),
            'seat_number' => 'Crew',
        ]);

        $others = User::factory(10)->create();
        $users = $others->concat([$passenger, $attendant]);
        $users->each(fn (User $user) => Profile::factory()->create(['user_id' => $user->id]));

        // posts from random people, plus a few from the demo accounts
        $posts = Post::factory(12)->create(['user_id' => fn () => $others->random()->id]);
        $posts->push(Post::factory()->create([
            'user_id' => $attendant->id,
            'category' => 'announcement',
            'content' => 'We will be starting the meal service in about 20 minutes. Please let us know about any allergies.',
        ]));
        $passengerPosts = Post::factory(2)->create(['user_id' => $passenger->id]);
        $posts = $posts->concat($passengerPosts);

        $this->addImages($posts);

        $posts->each(function (Post $post) use ($users): void {
            $post->savedByUsers()->attach($users->random(rand(0, 3))->pluck('id'));

            Comment::factory(rand(0, 3))->create([
                'user_id' => fn () => $users->random()->id,
                'commentable_id' => $post->id,
                'commentable_type' => Post::class,
            ]);
        });

        // the passenger has saved a couple of posts so the profile page has something to show
        $passenger->savedPosts()->syncWithoutDetaching($posts->random(2)->pluck('id'));

        // comments on the passenger's posts with notifications, so the badge shows after login
        $passengerPosts->each(function (Post $post) use ($others): void {
            $comment = Comment::factory()->create([
                'user_id' => $others->random()->id,
                'commentable_id' => $post->id,
                'commentable_type' => Post::class,
            ]);

            $post->user->notify(new NewComment($comment));
        });

        $this->seedLavatories($users, $attendant);
    }

    private function seedLavatories($users, User $attendant): void
    {
        $lavatories = collect([
            ['location' => 'Front-One', 'status' => 'vacant', 'gender_type' => 'unisex'],
            ['location' => 'Mid-One', 'status' => 'occupied', 'gender_type' => 'unisex'],
            ['location' => 'Mid-Two', 'status' => 'occupied', 'gender_type' => 'accessible'],
            ['location' => 'Rear-One', 'status' => 'out_of_service', 'gender_type' => 'unisex'],
        ])->map(fn (array $data) => Lavatory::create($data));

        $lavatories->each(function (Lavatory $lavatory) use ($users, $attendant): void {
            // some older logs, then a final one that matches the current status
            LavatoryLog::factory(2)->create([
                'lavatory_id' => $lavatory->id,
                'user_id' => $attendant->id,
                'created_at' => now()->subHour(),
            ]);

            LavatoryLog::factory()->create([
                'lavatory_id' => $lavatory->id,
                'user_id' => $attendant->id,
                'status' => $lavatory->status,
                'wait_time_minutes' => $lavatory->status === 'occupied' ? rand(3, 10) : 0,
            ]);

            Comment::factory(rand(1, 2))->create([
                'user_id' => fn () => $users->random()->id,
                'commentable_id' => $lavatory->id,
                'commentable_type' => Lavatory::class,
                'body' => fn () => fake()->randomElement([
                    'Out of hand soap in here.',
                    'Queue was about 5 people a minute ago.',
                    'Very clean, thanks crew!',
                    'The lock is a bit stiff.',
                ]),
            ]);
        });
    }

    // copies the demo pictures into storage and puts them on a few posts
    private function addImages($posts): void
    {
        $images = glob(database_path('seeders/images/*.png'));

        foreach ($images as $index => $image) {
            $path = Storage::disk('public')->putFile('posts', new File($image));
            $posts[$index]->update(['image_path' => $path]);
        }
    }
}

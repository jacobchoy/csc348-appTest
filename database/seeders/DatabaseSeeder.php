<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Lavatory;
use App\Models\LavatoryBooking;
use App\Models\LavatoryLog;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use App\Notifications\NewComment;
use App\Services\FlightDataService;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    // used to alternate which posts show the seat
    private int $postCount = 0;

    private string $flightNumber;

    public function run(FlightDataService $flightData): void
    {
        // grab a real plane in the air right now, or use the one in .env if the api isn't set up
        $this->flightNumber = $flightData->randomActiveFlight() ?? config('services.flight_data.demo_flight');

        // all the text comes from this file so it's easy to change
        $content = require database_path('seeders/demo-content.php');

        $passenger = $this->makeUser($content['passenger'], 'passenger@test.test', 'passenger', '14A');
        $attendant = $this->makeUser($content['attendant'], 'attendant@test.test', 'attendant', 'J1');

        $others = collect($content['other_users'])->map(function (array $person, int $i) {
            // random seat like 23F
            $seat = rand(1, 30).fake()->randomElement(['A', 'B', 'C', 'D', 'E', 'F']);

            return $this->makeUser($person, "user{$i}@test.test", 'passenger', $seat);
        });

        $users = $others->concat([$passenger, $attendant]);

        // posts, spread out over the last few hours so the feed order looks real
        $posts = collect();
        foreach ($content['posts'] as $post) {
            $posts->push($this->makePost($others->random(), $post));
        }
        foreach ($content['attendant_posts'] as $post) {
            $posts->push($this->makePost($attendant, $post));
        }
        $passengerPosts = collect($content['passenger_posts'])->map(fn (array $post) => $this->makePost($passenger, $post));
        $posts = $posts->concat($passengerPosts);

        $this->addImages($posts);

        $posts->each(function (Post $post) use ($users, $content): void {
            $post->savedByUsers()->attach($users->random(rand(0, min(3, $users->count())))->pluck('id'));
            $post->likedByUsers()->attach($users->random(rand(0, min(5, $users->count())))->pluck('id'));

            $commentCount = rand(1, 4);
            for ($i = 0; $i < $commentCount; $i++) {
                $post->comments()->create([
                    'user_id' => $users->random()->id,
                    'body' => fake()->randomElement($content['comments']),
                ]);
            }
        });

        // the passenger has saved a couple of posts so the profile page has something to show
        $passenger->savedPosts()->syncWithoutDetaching($posts->random(min(2, $posts->count()))->pluck('id'));

        // comments on the passenger's posts with notifications, so the badge shows after login
        $passengerPosts->each(function (Post $post) use ($others, $content): void {
            $comment = $post->comments()->create([
                'user_id' => $others->random()->id,
                'body' => fake()->randomElement($content['comments']),
            ]);

            $post->user->notify(new NewComment($comment));
        });

        $this->seedLavatories($users, $attendant, $content['lavatory_comments']);
        $this->seedBookings($others);
    }

    // a few bookings by other people, the passenger is left free to book one in the demo
    private function seedBookings(Collection $others): void
    {
        $slots = LavatoryBooking::upcomingSlots();

        Lavatory::where('status', '!=', 'out_of_service')->get()->each(function (Lavatory $lavatory) use ($others, $slots): void {
            foreach ([1, 3] as $slot) {
                $lavatory->bookings()->create([
                    'user_id' => $others->random()->id,
                    'booked_for' => $slots[$slot],
                ]);
            }
        });
    }

    private function makeUser(array $person, string $email, string $role, string $seat): User
    {
        $user = User::factory()->create([
            'name' => $person['name'],
            'email' => $email,
            'password' => Hash::make('123'),
            'role' => $role,
            'seat_number' => $seat,
            // everyone is on the same flight
            'flight_number' => $this->flightNumber,
        ]);

        Profile::create(['user_id' => $user->id, 'bio' => $person['bio']]);

        return $user;
    }

    private function makePost(User $user, array $post): Post
    {
        // factory() so created_at can be set, create() would ignore it
        return Post::factory()->create([
            'user_id' => $user->id,
            'category' => $post['category'],
            'content' => $post['content'],
            // every other post shows the seat so you see both in the feed
            'show_seat' => $this->postCount++ % 2 === 0,
            'created_at' => now()->subMinutes(rand(5, 360)),
        ]);
    }

    private function seedLavatories(Collection $users, User $attendant, array $comments): void
    {
        $lavatories = collect([
            ['location' => 'Front-One', 'status' => 'vacant', 'gender_type' => 'unisex'],
            ['location' => 'Mid-One', 'status' => 'occupied', 'gender_type' => 'unisex'],
            ['location' => 'Mid-Two', 'status' => 'occupied', 'gender_type' => 'accessible'],
            ['location' => 'Rear-One', 'status' => 'out_of_service', 'gender_type' => 'unisex'],
        ])->map(fn (array $data) => Lavatory::create($data));

        $lavatories->each(function (Lavatory $lavatory) use ($users, $attendant, $comments): void {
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

            $commentCount = rand(1, 3);
            for ($i = 0; $i < $commentCount; $i++) {
                $lavatory->comments()->create([
                    'user_id' => $users->random()->id,
                    'body' => fake()->randomElement($comments),
                ]);
            }
        });
    }

    // copies your pictures from database/seeders/images onto the first few posts
    private function addImages(Collection $posts): void
    {
        $images = glob(database_path('seeders/images/*.{png,jpg,jpeg}'), GLOB_BRACE);

        foreach ($images as $index => $image) {
            if (! isset($posts[$index])) {
                break;
            }

            $path = Storage::disk('public')->putFile('posts', new File($image));
            $posts[$index]->update(['image_path' => $path]);
        }
    }
}

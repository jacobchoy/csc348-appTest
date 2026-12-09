<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Lavatory;
use App\Models\LavatoryBooking;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_everything_needed_for_the_demo(): void
    {
        Storage::fake('public');
        config(['services.flight_data.demo_flight' => 'JG2980']);

        $this->seed();

        $passenger = User::where('email', 'passenger@test.test')->first();
        $attendant = User::where('email', 'attendant@test.test')->first();

        $this->assertSame('passenger', $passenger->role);
        $this->assertSame('attendant', $attendant->role);
        $this->assertSame('JG2980', $passenger->flight_number);

        $this->assertNotNull($passenger->profile);
        $this->assertGreaterThan(0, $passenger->posts()->count());
        $this->assertGreaterThan(0, $passenger->savedPosts()->count());
        $this->assertGreaterThan(0, $passenger->unreadNotifications()->count());

        // every post written in demo-content.php gets created
        $content = require database_path('seeders/demo-content.php');
        $expected = count($content['posts']) + count($content['passenger_posts']) + count($content['attendant_posts']);
        $this->assertSame($expected, Post::count());
        $this->assertSame($content['passenger']['name'], $passenger->name);

        // some posts show the seat and some are anonymous
        $this->assertGreaterThan(0, Post::where('show_seat', true)->count());
        $this->assertGreaterThan(0, Post::where('show_seat', false)->count());

        // other people have bookings, the passenger is left free to book
        $this->assertGreaterThan(0, LavatoryBooking::count());
        $this->assertSame(0, $passenger->lavatoryBookings()->count());

        $this->assertSame(4, Lavatory::count());
        $this->assertGreaterThan(0, Comment::where('commentable_type', Lavatory::class)->count());

        // each lavatory's newest log should match its current status
        Lavatory::with('latestLog')->get()->each(function (Lavatory $lavatory) {
            $this->assertSame($lavatory->status, $lavatory->latestLog->status);
        });
    }

    public function test_seeded_pages_load_for_both_accounts(): void
    {
        Storage::fake('public');
        $this->seed();

        foreach (['passenger@test.test', 'attendant@test.test'] as $email) {
            $user = User::where('email', $email)->first();

            $this->actingAs($user)->get('/')->assertOk();
            $this->actingAs($user)->get('/lavatories')->assertOk();
            $this->actingAs($user)->get("/users/{$user->id}")->assertOk();
            $this->actingAs($user)->get('/notifications')->assertOk();
            $this->actingAs($user)->get('/flight')->assertOk();
        }
    }
}

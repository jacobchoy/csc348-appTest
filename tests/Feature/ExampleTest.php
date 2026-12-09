<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirectToRoute('login');
    }

    public function test_login_page_is_public(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_a_user_can_log_in_and_view_the_home_page(): void
    {
        $user = User::factory()->create([
            'email' => 'passenger@plane.test',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertOk()->assertSee(config('app.name').' feed');
    }

    public function test_an_authenticated_user_can_view_posts_and_their_authors(): void
    {
        $user = User::factory()->create([
            'name' => 'Ava Passenger',
        ]);

        Post::factory()->create([
            'user_id' => $user->id,
            'content' => 'A visible seeded post',
            'category' => 'announcement',
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Ava Passenger')
            ->assertSee('A visible seeded post')
            ->assertSee('announcement');
    }

    public function test_the_post_feed_is_paginated(): void
    {
        $user = User::factory()->create();
        // 7 per page, so 8 posts makes 2 pages
        Post::factory()->count(8)->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Page 1 of 2')
            ->assertSee('Next');

        $this->actingAs($user)
            ->get('/?page=2')
            ->assertOk()
            ->assertSee('Page 2 of 2');
    }

    public function test_invalid_login_credentials_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirectToRoute('login');
        $this->assertGuest();
    }
}

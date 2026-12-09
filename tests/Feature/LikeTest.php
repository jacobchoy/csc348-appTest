<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikeTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_like_and_unlike_a_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $this->actingAs($user)->post("/posts/{$post->id}/like")->assertRedirect();
        $this->assertSame(1, $post->likedByUsers()->count());

        $this->actingAs($user)->post("/posts/{$post->id}/like")->assertRedirect();
        $this->assertSame(0, $post->likedByUsers()->count());
    }

    public function test_feed_shows_like_count_and_liked_button(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        $post->likedByUsers()->attach([$user->id, User::factory()->create()->id]);

        $this->actingAs($user)
            ->get('/')
            ->assertSee('2 likes')
            ->assertSee('Liked')
            ->assertSee('aria-pressed="true"', false);
    }

    public function test_one_like_is_not_plural(): void
    {
        $post = Post::factory()->create();
        $post->likedByUsers()->attach(User::factory()->create()->id);

        $this->actingAs($post->user)
            ->get('/')
            ->assertSee('1 like')
            ->assertDontSee('1 likes');
    }

    public function test_guests_cannot_like_posts(): void
    {
        $post = Post::factory()->create();

        $this->post("/posts/{$post->id}/like")->assertRedirect('/login');
        $this->assertDatabaseCount('post_likes', 0);
    }
}

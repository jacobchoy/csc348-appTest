<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavedPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_save_and_unsave_a_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $this->actingAs($user)->post("/posts/{$post->id}/save")->assertRedirect();
        $this->assertTrue($user->savedPosts()->where('posts.id', $post->id)->exists());

        $this->actingAs($user)->post("/posts/{$post->id}/save")->assertRedirect();
        $this->assertFalse($user->savedPosts()->where('posts.id', $post->id)->exists());
    }

    public function test_feed_button_says_unsave_for_saved_posts(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        $user->savedPosts()->attach($post->id);

        $this->actingAs($user)
            ->get('/')
            ->assertSee('Unsave')
            ->assertSee('Saved by 1');
    }

    public function test_saved_posts_show_on_the_profile_page(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['content' => 'Worth keeping']);
        $user->savedPosts()->attach($post->id);

        $this->actingAs($user)
            ->get("/users/{$user->id}")
            ->assertOk()
            ->assertSee('Saved posts (1)')
            ->assertSee('Worth keeping')
            ->assertSee($post->user->name);
    }

    public function test_you_cannot_see_someone_elses_saved_posts(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $post = Post::factory()->create(['content' => 'Secretly saved']);
        $owner->savedPosts()->attach($post->id);

        $this->actingAs($visitor)
            ->get("/users/{$owner->id}")
            ->assertOk()
            ->assertDontSee('Saved posts')
            ->assertDontSee('Secretly saved');
    }

    public function test_guests_cannot_save_posts(): void
    {
        $post = Post::factory()->create();

        $this->post("/posts/{$post->id}/save")->assertRedirect('/login');
        $this->assertDatabaseCount('post_user', 0);
    }
}

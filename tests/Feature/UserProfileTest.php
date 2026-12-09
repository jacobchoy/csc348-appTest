<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Lavatory;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_shows_bio_posts_and_comments(): void
    {
        $user = User::factory()->create(['name' => 'Priya Window']);
        Profile::factory()->create(['user_id' => $user->id, 'bio' => 'Frequent flyer']);
        Post::factory()->create(['user_id' => $user->id, 'content' => 'My first post']);

        $post = Post::factory()->create(['content' => 'Someone elses post']);
        Comment::factory()->create([
            'user_id' => $user->id,
            'body' => 'Nice one',
            'commentable_id' => $post->id,
            'commentable_type' => Post::class,
        ]);

        $lavatory = Lavatory::factory()->create(['location' => 'Rear-One']);
        Comment::factory()->create([
            'user_id' => $user->id,
            'body' => 'Out of soap',
            'commentable_id' => $lavatory->id,
            'commentable_type' => Lavatory::class,
        ]);

        $this->actingAs($user)
            ->get("/users/{$user->id}")
            ->assertOk()
            ->assertSee('Priya Window')
            ->assertSee('Frequent flyer')
            ->assertSee('My first post')
            ->assertSee('Nice one')
            ->assertSee('Someone elses post')
            ->assertSee('Out of soap')
            ->assertSee('Rear-One');
    }

    public function test_profile_posts_and_comments_link_to_the_full_post(): void
    {
        $user = User::factory()->create();
        $ownPost = Post::factory()->create(['user_id' => $user->id]);
        $otherPost = Post::factory()->create();
        Comment::factory()->create([
            'user_id' => $user->id,
            'commentable_id' => $otherPost->id,
            'commentable_type' => Post::class,
        ]);

        $this->actingAs($user)
            ->get("/users/{$user->id}")
            ->assertSee(route('posts.show', $ownPost))
            ->assertSee(route('posts.show', $otherPost));
    }

    public function test_author_names_link_to_their_profile(): void
    {
        $post = Post::factory()->create();

        $this->actingAs($post->user)
            ->get('/')
            ->assertSee(route('users.show', $post->user));
    }

    public function test_profile_page_works_without_a_bio(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get("/users/{$user->id}")
            ->assertOk()
            ->assertSee('has not written a bio yet');
    }
}

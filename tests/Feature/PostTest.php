<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_create_a_post(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/posts', ['content' => 'Anyone want to swap to a window seat?', 'category' => 'seat_swap'])
            ->assertRedirect('/');

        $this->assertDatabaseHas('posts', [
            'user_id' => $user->id,
            'content' => 'Anyone want to swap to a window seat?',
        ]);

        $this->actingAs($user)->get('/')->assertSee('Anyone want to swap to a window seat?');
    }

    public function test_a_single_post_page_shows_the_post_and_its_comments(): void
    {
        $post = Post::factory()->create(['content' => 'Just this one']);
        $post->comments()->create(['user_id' => $post->user_id, 'body' => 'A reply']);

        $this->actingAs($post->user)
            ->get("/posts/{$post->id}")
            ->assertOk()
            ->assertSee('Just this one')
            ->assertSee('A reply');
    }

    public function test_post_needs_valid_content_and_category(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/posts/create')
            ->post('/posts', ['content' => '', 'category' => 'not_a_category'])
            ->assertRedirect('/posts/create')
            ->assertSessionHasErrors(['content', 'category']);

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_a_user_can_edit_their_own_post(): void
    {
        $post = Post::factory()->create();

        $this->actingAs($post->user)->get("/posts/{$post->id}/edit")->assertOk();

        $this->actingAs($post->user)
            ->put("/posts/{$post->id}", ['content' => 'Edited post', 'category' => 'general'])
            ->assertRedirect('/');

        $this->assertSame('Edited post', $post->fresh()->content);
    }

    public function test_a_passenger_cannot_edit_someone_elses_post(): void
    {
        $post = Post::factory()->create(['content' => 'Original']);
        $other = User::factory()->create(['role' => 'passenger']);

        $this->actingAs($other)->get("/posts/{$post->id}/edit")->assertForbidden();

        $this->actingAs($other)
            ->put("/posts/{$post->id}", ['content' => 'Hacked', 'category' => 'general'])
            ->assertForbidden();

        $this->assertSame('Original', $post->fresh()->content);
    }

    public function test_an_attendant_can_edit_any_post(): void
    {
        $post = Post::factory()->create();
        $attendant = User::factory()->create(['role' => 'attendant']);

        $this->actingAs($attendant)
            ->put("/posts/{$post->id}", ['content' => 'Edited by crew', 'category' => 'announcement'])
            ->assertRedirect('/');

        $this->assertSame('Edited by crew', $post->fresh()->content);
    }

    public function test_a_post_can_show_the_authors_seat(): void
    {
        $user = User::factory()->create(['seat_number' => '22F']);

        $this->actingAs($user)->post('/posts', [
            'content' => 'Window seat views',
            'category' => 'general',
            'show_seat' => '1',
        ]);

        $this->assertTrue(Post::first()->show_seat);
        $this->actingAs($user)->get('/')->assertSee('Seat 22F');
    }

    public function test_a_post_is_anonymous_if_the_box_is_not_ticked(): void
    {
        $user = User::factory()->create(['seat_number' => '22F']);

        $this->actingAs($user)->post('/posts', [
            'content' => 'Keeping my seat secret',
            'category' => 'general',
        ]);

        $this->assertFalse(Post::first()->show_seat);
        $this->actingAs($user)
            ->get('/')
            ->assertSee('Anonymous seat')
            ->assertDontSee('Seat 22F');
    }

    public function test_seat_can_be_hidden_again_when_editing(): void
    {
        $post = Post::factory()->create(['show_seat' => true]);

        $this->actingAs($post->user)->put("/posts/{$post->id}", [
            'content' => 'Edited',
            'category' => 'general',
        ]);

        $this->assertFalse($post->fresh()->show_seat);
    }

    public function test_attendant_posts_show_a_crew_badge(): void
    {
        $attendant = User::factory()->create(['role' => 'attendant']);
        Post::factory()->create(['user_id' => $attendant->id]);

        $this->actingAs($attendant)
            ->get('/')
            ->assertSee('<span class="crew-badge">Crew</span>', false)
            ->assertSee('crew-post');
    }

    public function test_passenger_posts_do_not_show_a_crew_badge(): void
    {
        $post = Post::factory()->create();

        $this->actingAs($post->user)
            ->get('/')
            ->assertDontSee('crew-badge')
            ->assertDontSee('crew-post');
    }

    public function test_edit_link_only_shows_on_posts_you_can_edit(): void
    {
        $mine = Post::factory()->create();
        $notMine = Post::factory()->create();

        $this->actingAs($mine->user)
            ->get('/')
            ->assertSee(route('posts.edit', $mine))
            ->assertDontSee(route('posts.edit', $notMine));
    }
}

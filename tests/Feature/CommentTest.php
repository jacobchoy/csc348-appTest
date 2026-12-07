<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_comments_are_shown_with_their_post_and_author(): void
    {
        $post = Post::factory()->create();
        $author = User::factory()->create(['name' => 'Sam Commenter']);
        Comment::factory()->create([
            'user_id' => $author->id,
            'body' => 'The snacks are great',
            'commentable_id' => $post->id,
            'commentable_type' => Post::class,
        ]);

        $this->actingAs($author)
            ->get('/')
            ->assertSee('Sam Commenter')
            ->assertSee('The snacks are great');
    }

    public function test_a_user_can_post_a_comment_with_ajax(): void
    {
        $post = Post::factory()->create();
        $user = User::factory()->create(['name' => 'Ajax User']);

        $this->actingAs($user)
            ->postJson("/posts/{$post->id}/comments", ['body' => 'Hello from row 12'])
            ->assertCreated()
            ->assertJsonPath('html', fn ($html) => str_contains($html, 'Hello from row 12') && str_contains($html, 'Ajax User'));

        $this->assertDatabaseHas('comments', [
            'user_id' => $user->id,
            'body' => 'Hello from row 12',
            'commentable_id' => $post->id,
            'commentable_type' => Post::class,
        ]);
    }

    public function test_an_empty_comment_returns_a_validation_error(): void
    {
        $post = Post::factory()->create();

        $this->actingAs($post->user)
            ->postJson("/posts/{$post->id}/comments", ['body' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors('body');

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_a_user_can_edit_their_own_comment(): void
    {
        $comment = $this->makeComment('Original comment');

        $this->actingAs($comment->user)->get("/comments/{$comment->id}/edit")->assertOk();

        $this->actingAs($comment->user)
            ->put("/comments/{$comment->id}", ['body' => 'Edited comment'])
            ->assertRedirect('/');

        $this->assertSame('Edited comment', $comment->fresh()->body);
    }

    public function test_a_passenger_cannot_edit_someone_elses_comment(): void
    {
        $comment = $this->makeComment('Original comment');
        $other = User::factory()->create(['role' => 'passenger']);

        $this->actingAs($other)->get("/comments/{$comment->id}/edit")->assertForbidden();

        $this->actingAs($other)
            ->put("/comments/{$comment->id}", ['body' => 'Hacked'])
            ->assertForbidden();

        $this->assertSame('Original comment', $comment->fresh()->body);
    }

    public function test_an_attendant_can_edit_any_comment(): void
    {
        $comment = $this->makeComment('Rude comment');
        $attendant = User::factory()->create(['role' => 'attendant']);

        $this->actingAs($attendant)
            ->put("/comments/{$comment->id}", ['body' => 'Edited by crew'])
            ->assertRedirect('/');

        $this->assertSame('Edited by crew', $comment->fresh()->body);
    }

    public function test_an_edited_comment_cannot_be_empty(): void
    {
        $comment = $this->makeComment('Original comment');

        $this->actingAs($comment->user)
            ->put("/comments/{$comment->id}", ['body' => ''])
            ->assertSessionHasErrors('body');

        $this->assertSame('Original comment', $comment->fresh()->body);
    }

    private function makeComment(string $body): Comment
    {
        $post = Post::factory()->create();

        return Comment::factory()->create([
            'body' => $body,
            'commentable_id' => $post->id,
            'commentable_type' => Post::class,
        ]);
    }

    public function test_guests_cannot_comment(): void
    {
        $post = Post::factory()->create();

        $this->postJson("/posts/{$post->id}/comments", ['body' => 'Hi'])->assertUnauthorized();

        $this->assertDatabaseCount('comments', 0);
    }
}

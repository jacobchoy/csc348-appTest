<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Notifications\NewComment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_owner_is_notified_when_someone_comments(): void
    {
        Notification::fake();
        $post = Post::factory()->create();
        $commenter = User::factory()->create();

        $this->actingAs($commenter)->postJson("/posts/{$post->id}/comments", ['body' => 'Nice post']);

        Notification::assertSentTo($post->user, NewComment::class);
    }

    public function test_no_notification_when_commenting_on_your_own_post(): void
    {
        Notification::fake();
        $post = Post::factory()->create();

        $this->actingAs($post->user)->postJson("/posts/{$post->id}/comments", ['body' => 'Replying to myself']);

        Notification::assertNothingSent();
    }

    public function test_notifications_page_shows_and_marks_them_as_read(): void
    {
        $post = Post::factory()->create(['content' => 'Is the wifi working?']);
        $commenter = User::factory()->create(['name' => 'Leo Aisle']);

        $this->actingAs($commenter)->postJson("/posts/{$post->id}/comments", ['body' => 'Works for me']);

        $owner = $post->user;
        $this->assertSame(1, $owner->unreadNotifications()->count());

        $this->actingAs($owner)
            ->get('/notifications')
            ->assertOk()
            ->assertSee('Leo Aisle')
            ->assertSee('Is the wifi working?')
            ->assertSee('Works for me');

        $this->assertSame(0, $owner->unreadNotifications()->count());
    }

    public function test_notification_links_to_the_post(): void
    {
        $post = Post::factory()->create();
        $commenter = User::factory()->create();

        $this->actingAs($commenter)->postJson("/posts/{$post->id}/comments", ['body' => 'Look at this']);

        $this->actingAs($post->user)
            ->get('/notifications')
            ->assertSee(route('posts.show', $post));
    }

    public function test_unread_count_shows_in_the_header(): void
    {
        $post = Post::factory()->create();
        $commenter = User::factory()->create();

        $this->actingAs($commenter)->postJson("/posts/{$post->id}/comments", ['body' => 'Hi']);

        $this->actingAs($post->user)
            ->get('/')
            ->assertSee('<span class="badge">1</span>', false);
    }
}

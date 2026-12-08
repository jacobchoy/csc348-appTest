<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Lavatory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LavatoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_lavatory_page_shows_status_wait_time_and_comments(): void
    {
        $user = User::factory()->create();
        $lavatory = Lavatory::factory()->create(['location' => 'Front-One', 'status' => 'occupied']);
        $lavatory->lavatoryLogs()->create(['status' => 'occupied', 'wait_time_minutes' => 7]);
        Comment::factory()->create([
            'body' => 'Queue is long',
            'commentable_id' => $lavatory->id,
            'commentable_type' => Lavatory::class,
        ]);

        $this->actingAs($user)
            ->get('/lavatories')
            ->assertOk()
            ->assertSee('Front-One')
            ->assertSee('Occupied')
            ->assertSeeText('about 7 min')
            ->assertSee('Queue is long');
    }

    public function test_a_user_can_comment_on_a_lavatory_with_ajax(): void
    {
        $user = User::factory()->create();
        $lavatory = Lavatory::factory()->create();

        $this->actingAs($user)
            ->postJson("/lavatories/{$lavatory->id}/comments", ['body' => 'No paper towels'])
            ->assertCreated();

        $this->assertDatabaseHas('comments', [
            'body' => 'No paper towels',
            'commentable_id' => $lavatory->id,
            'commentable_type' => Lavatory::class,
        ]);
    }

    public function test_an_attendant_can_override_the_status(): void
    {
        $attendant = User::factory()->create(['role' => 'attendant']);
        $lavatory = Lavatory::factory()->create(['status' => 'vacant']);

        $this->actingAs($attendant)
            ->patch("/lavatories/{$lavatory->id}/status", ['status' => 'out_of_service', 'wait_time_minutes' => 0])
            ->assertRedirect('/lavatories');

        $this->assertSame('out_of_service', $lavatory->fresh()->status);
        $this->assertDatabaseHas('lavatory_logs', [
            'lavatory_id' => $lavatory->id,
            'user_id' => $attendant->id,
            'status' => 'out_of_service',
        ]);
    }

    public function test_a_passenger_cannot_change_the_status(): void
    {
        $passenger = User::factory()->create(['role' => 'passenger']);
        $lavatory = Lavatory::factory()->create(['status' => 'vacant']);

        $this->actingAs($passenger)
            ->patch("/lavatories/{$lavatory->id}/status", ['status' => 'occupied', 'wait_time_minutes' => 5])
            ->assertForbidden();

        $this->assertSame('vacant', $lavatory->fresh()->status);
    }

    public function test_status_form_only_shows_for_attendants(): void
    {
        $lavatory = Lavatory::factory()->create();
        $formUrl = route('lavatories.status', $lavatory);

        $this->actingAs(User::factory()->create(['role' => 'passenger']))
            ->get('/lavatories')
            ->assertDontSee($formUrl);

        $this->actingAs(User::factory()->create(['role' => 'attendant']))
            ->get('/lavatories')
            ->assertSee($formUrl);
    }

    public function test_status_must_be_valid(): void
    {
        $attendant = User::factory()->create(['role' => 'attendant']);
        $lavatory = Lavatory::factory()->create(['status' => 'vacant']);

        $this->actingAs($attendant)
            ->patch("/lavatories/{$lavatory->id}/status", ['status' => 'exploded', 'wait_time_minutes' => 5])
            ->assertSessionHasErrors('status');

        $this->assertSame('vacant', $lavatory->fresh()->status);
    }

    public function test_statuses_endpoint_returns_current_status_as_json(): void
    {
        $user = User::factory()->create();
        $lavatory = Lavatory::factory()->create(['status' => 'out_of_service']);
        $lavatory->lavatoryLogs()->create(['status' => 'out_of_service', 'wait_time_minutes' => 12]);

        $this->actingAs($user)
            ->getJson('/lavatories/statuses')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $lavatory->id,
                'status' => 'out_of_service',
                'label' => 'Out of service',
                'wait_time_minutes' => 12,
            ]);
    }

    public function test_statuses_endpoint_shows_changes_made_by_an_attendant(): void
    {
        $attendant = User::factory()->create(['role' => 'attendant']);
        $lavatory = Lavatory::factory()->create(['status' => 'vacant']);

        $this->actingAs($attendant)
            ->patch("/lavatories/{$lavatory->id}/status", ['status' => 'occupied', 'wait_time_minutes' => 4]);

        $this->actingAs(User::factory()->create())
            ->getJson('/lavatories/statuses')
            ->assertJsonFragment(['status' => 'occupied', 'wait_time_minutes' => 4]);
    }

    public function test_guests_cannot_poll_statuses(): void
    {
        $this->getJson('/lavatories/statuses')->assertUnauthorized();
    }

    public function test_editing_a_lavatory_comment_goes_back_to_lavatories(): void
    {
        $lavatory = Lavatory::factory()->create();
        $comment = Comment::factory()->create([
            'commentable_id' => $lavatory->id,
            'commentable_type' => Lavatory::class,
        ]);

        $this->actingAs($comment->user)
            ->put("/comments/{$comment->id}", ['body' => 'Fixed now'])
            ->assertRedirect('/lavatories');
    }
}

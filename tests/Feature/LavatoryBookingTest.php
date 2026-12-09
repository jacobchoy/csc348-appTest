<?php

namespace Tests\Feature;

use App\Models\Lavatory;
use App\Models\LavatoryBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LavatoryBookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // freeze the clock at 10:05 so the first slot is always 10:15
        $this->travelTo(now()->setTime(10, 5));
    }

    private function slot(string $time): string
    {
        return now()->setTimeFromTimeString($time)->format('Y-m-d H:i:s');
    }

    public function test_slots_start_at_the_next_quarter_hour(): void
    {
        $slots = LavatoryBooking::upcomingSlots();

        $this->assertCount(8, $slots);
        $this->assertSame('10:15', $slots[0]->format('H:i'));
        $this->assertSame('12:00', $slots[7]->format('H:i'));
    }

    public function test_a_user_can_book_a_slot(): void
    {
        $user = User::factory()->create();
        $lavatory = Lavatory::factory()->create(['status' => 'vacant']);

        $this->actingAs($user)
            ->post("/lavatories/{$lavatory->id}/bookings", ['booked_for' => $this->slot('10:30')])
            ->assertRedirect('/lavatories')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('lavatory_bookings', [
            'lavatory_id' => $lavatory->id,
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)->get('/lavatories')->assertSee('your booking');
    }

    public function test_the_same_slot_cannot_be_booked_twice(): void
    {
        $lavatory = Lavatory::factory()->create(['status' => 'vacant']);
        $lavatory->bookings()->create(['user_id' => User::factory()->create()->id, 'booked_for' => $this->slot('10:30')]);

        $this->actingAs(User::factory()->create())
            ->post("/lavatories/{$lavatory->id}/bookings", ['booked_for' => $this->slot('10:30')])
            ->assertSessionHasErrors('booked_for');

        $this->assertDatabaseCount('lavatory_bookings', 1);
    }

    public function test_you_can_only_have_one_booking_at_a_time(): void
    {
        $user = User::factory()->create();
        $lavatory = Lavatory::factory()->create(['status' => 'vacant']);
        $lavatory->bookings()->create(['user_id' => $user->id, 'booked_for' => $this->slot('10:30')]);

        $this->actingAs($user)
            ->post("/lavatories/{$lavatory->id}/bookings", ['booked_for' => $this->slot('11:00')])
            ->assertSessionHasErrors('booked_for');

        $this->assertDatabaseCount('lavatory_bookings', 1);
    }

    public function test_you_cannot_book_a_time_that_was_not_offered(): void
    {
        $lavatory = Lavatory::factory()->create(['status' => 'vacant']);

        $this->actingAs(User::factory()->create())
            ->post("/lavatories/{$lavatory->id}/bookings", ['booked_for' => $this->slot('18:00')])
            ->assertSessionHasErrors('booked_for');

        $this->assertDatabaseCount('lavatory_bookings', 0);
    }

    public function test_an_out_of_service_lavatory_cannot_be_booked(): void
    {
        $lavatory = Lavatory::factory()->create(['status' => 'out_of_service']);

        $this->actingAs(User::factory()->create())
            ->post("/lavatories/{$lavatory->id}/bookings", ['booked_for' => $this->slot('10:30')])
            ->assertSessionHasErrors('booked_for');

        $this->assertDatabaseCount('lavatory_bookings', 0);
    }

    public function test_you_can_cancel_your_own_booking(): void
    {
        $user = User::factory()->create();
        $lavatory = Lavatory::factory()->create();
        $booking = $lavatory->bookings()->create(['user_id' => $user->id, 'booked_for' => $this->slot('10:30')]);

        $this->actingAs($user)->delete("/bookings/{$booking->id}")->assertRedirect('/lavatories');

        $this->assertDatabaseCount('lavatory_bookings', 0);
    }

    public function test_you_cannot_cancel_someone_elses_booking(): void
    {
        $lavatory = Lavatory::factory()->create();
        $booking = $lavatory->bookings()->create(['user_id' => User::factory()->create()->id, 'booked_for' => $this->slot('10:30')]);

        $this->actingAs(User::factory()->create())->delete("/bookings/{$booking->id}")->assertForbidden();

        $this->assertDatabaseCount('lavatory_bookings', 1);
    }

    public function test_taken_slots_are_not_offered_in_the_dropdown(): void
    {
        $lavatory = Lavatory::factory()->create(['status' => 'vacant']);
        $lavatory->bookings()->create(['user_id' => User::factory()->create()->id, 'booked_for' => $this->slot('10:30')]);

        $this->actingAs(User::factory()->create())
            ->get('/lavatories')
            ->assertDontSee('value="'.$this->slot('10:30').'"', false)
            ->assertSee('value="'.$this->slot('10:45').'"', false);
    }
}

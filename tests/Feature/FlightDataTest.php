<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\FlightDataService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FlightDataTest extends TestCase
{
    use RefreshDatabase;

    private function fakeApiResponse(?array $live = null): array
    {
        return [
            'data' => [[
                'departure' => ['airport' => 'Heathrow'],
                'arrival' => ['airport' => 'John F Kennedy International', 'estimated' => '2026-12-08T16:45:00+00:00'],
                'live' => $live,
            ]],
        ];
    }

    public function test_feed_shows_live_flight_data_from_the_api(): void
    {
        config(['services.flight_data.key' => 'test-key']);
        Http::fake(['*' => Http::response($this->fakeApiResponse([
            'altitude' => 10668,
            'speed_horizontal' => 870,
        ]))]);

        $user = User::factory()->create(['flight_number' => 'BA117']);

        $this->actingAs($user)
            ->get('/flight')
            ->assertOk()
            ->assertSee('Flight BA117')
            ->assertSee('Heathrow')
            ->assertSee('John F Kennedy International')
            ->assertSee('10,668 m')
            ->assertSee('870 km/h')
            ->assertSee('16:45');

        Http::assertSent(fn (Request $request) => $request['access_key'] === 'test-key' && $request['flight_iata'] === 'BA117');
    }

    public function test_shows_not_available_when_plane_has_no_live_data(): void
    {
        config(['services.flight_data.key' => 'test-key']);
        Http::fake(['*' => Http::response($this->fakeApiResponse(null))]);

        $this->actingAs(User::factory()->create())
            ->get('/flight')
            ->assertSee('Heathrow')
            ->assertSee('Not available');
    }

    public function test_flight_page_still_works_when_the_api_fails(): void
    {
        config(['services.flight_data.key' => 'test-key']);
        Http::fake(['*' => Http::response(['error' => 'down'], 500)]);

        $this->actingAs(User::factory()->create())
            ->get('/flight')
            ->assertOk()
            ->assertSee('Live flight data is not available right now.');
    }

    public function test_a_flight_that_is_not_found_is_only_requested_once(): void
    {
        config(['services.flight_data.key' => 'test-key']);
        Http::fake(['*' => Http::response(['data' => []])]);
        $user = User::factory()->create(['flight_number' => 'FAKE1']);

        $this->actingAs($user)->get('/flight')->assertSee('Live flight data is not available right now.');
        $this->actingAs($user)->get('/flight')->assertSee('Live flight data is not available right now.');

        Http::assertSentCount(1);
    }

    public function test_no_request_is_made_without_an_api_key(): void
    {
        config(['services.flight_data.key' => null]);
        Http::fake();

        $this->actingAs(User::factory()->create())->get('/flight')->assertOk();

        Http::assertNothingSent();
    }

    public function test_service_can_be_swapped_out_in_the_container(): void
    {
        // because the controller gets the service from the container, a test can hand it a fake one
        $this->mock(FlightDataService::class, function ($mock) {
            $mock->shouldReceive('getFlight')->andReturn([
                'flight_number' => 'XX1',
                'from' => 'Mock Airport',
                'to' => 'Somewhere',
                'altitude' => 1000,
                'speed' => 500,
                'eta' => '12:00',
            ]);
        });

        $this->actingAs(User::factory()->create())
            ->get('/flight')
            ->assertSee('Mock Airport');
    }

    public function test_user_can_search_for_another_flight(): void
    {
        config(['services.flight_data.key' => 'test-key']);
        Http::fake(['*' => Http::response($this->fakeApiResponse())]);

        $this->actingAs(User::factory()->create(['flight_number' => 'BA117']))
            ->get('/flight?code=aa100')
            ->assertOk()
            ->assertSee('Flight AA100')
            ->assertSee('Back to our flight');

        Http::assertSent(fn (Request $request) => $request['flight_iata'] === 'AA100');
    }

    public function test_searching_a_flight_that_does_not_exist_shows_a_message(): void
    {
        config(['services.flight_data.key' => 'test-key']);
        Http::fake(['*' => Http::response(['data' => []])]);

        $this->actingAs(User::factory()->create())
            ->get('/flight?code=ZZ999')
            ->assertSee("We couldn't find flight ZZ999", false);
    }

    public function test_flight_code_must_be_letters_and_numbers(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/flight?code=BA-117!')
            ->assertSessionHasErrors('code');
    }

    public function test_random_active_flight_picks_a_plane_with_live_data(): void
    {
        config(['services.flight_data.key' => 'test-key']);
        Http::fake(['*' => Http::response(['data' => [
            ['flight' => ['iata' => 'LANDED1'], 'live' => null],
            ['flight' => ['iata' => 'UA900'], 'live' => ['altitude' => 11000]],
        ]])]);

        $this->assertSame('UA900', app(FlightDataService::class)->randomActiveFlight());

        Http::assertSent(fn (Request $request) => $request['flight_status'] === 'active');
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class FlightDataService
{
    public function __construct(
        private string $url,
        private ?string $key,
    ) {
    }

    // returns the flight info as an array, or null if we can't get it
    public function getFlight(?string $flightNumber): ?array
    {
        if (! $flightNumber || ! $this->key) {
            return null;
        }

        // the free plan only gives 100 requests a month so cache it for 10 mins.
        // a failed lookup is cached as [] because laravel won't cache null
        $flight = Cache::remember("flight-data-{$flightNumber}", now()->addMinutes(10), function () use ($flightNumber) {
            try {
                $response = Http::timeout(5)->get($this->url, [
                    'access_key' => $this->key,
                    'flight_iata' => $flightNumber,
                ]);
            } catch (\Exception $e) {
                return [];
            }

            $flight = $response->json('data.0');

            if ($response->failed() || ! $flight) {
                return [];
            }

            $eta = $flight['arrival']['estimated'] ?? $flight['arrival']['scheduled'] ?? null;

            return [
                'flight_number' => $flightNumber,
                'from' => $flight['departure']['airport'] ?? 'Unknown',
                'to' => $flight['arrival']['airport'] ?? 'Unknown',
                // live is empty when the plane isn't in the air
                'altitude' => $flight['live']['altitude'] ?? null,
                'speed' => $flight['live']['speed_horizontal'] ?? null,
                'eta' => $eta ? Carbon::parse($eta)->format('H:i') : null,
            ];
        });

        return $flight ?: null;
    }

    // picks a random plane that's in the air right now, used by the seeder as our flight
    public function randomActiveFlight(): ?string
    {
        if (! $this->key) {
            return null;
        }

        try {
            $response = Http::timeout(5)->get($this->url, [
                'access_key' => $this->key,
                'flight_status' => 'active',
            ]);
        } catch (\Exception $e) {
            return null;
        }

        // only keep flights that have a code and live position data
        $flights = collect($response->json('data', []))
            ->filter(fn ($flight) => ! empty($flight['flight']['iata']) && ! empty($flight['live']));

        return $flights->isEmpty() ? null : $flights->random()['flight']['iata'];
    }
}

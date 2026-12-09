<?php

namespace App\Http\Controllers;

use App\Services\FlightDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlightController extends Controller
{
    // laravel's service container passes this in automatically
    public function __construct(private FlightDataService $flightData)
    {
    }

    public function show(Request $request): View
    {
        $request->validate([
            'code' => ['nullable', 'alpha_num', 'max:8'],
        ]);

        // show the searched flight, otherwise the one the user is on
        $searched = $request->filled('code') ? strtoupper($request->code) : null;
        $flightNumber = $searched ?? $request->user()->flight_number;

        $flight = $this->flightData->getFlight($flightNumber);

        return view('flight.show', compact('flight', 'flightNumber', 'searched'));
    }
}

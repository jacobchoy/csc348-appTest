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
        $flight = $this->flightData->getFlight($request->user()->flight_number);

        return view('flight.show', compact('flight'));
    }
}

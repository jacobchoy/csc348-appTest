<?php

namespace App\Http\Controllers;

use App\Models\Lavatory;
use App\Models\LavatoryBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LavatoryBookingController extends Controller
{
    public function store(Request $request, Lavatory $lavatory): RedirectResponse
    {
        $slots = collect(LavatoryBooking::upcomingSlots())->map(fn ($slot) => $slot->format('Y-m-d H:i:s'));

        $validated = $request->validate([
            'booked_for' => [
                'required',
                // has to be one of the slots we offered
                Rule::in($slots),
                // and nobody else can have it for this lavatory
                Rule::unique('lavatory_bookings')->where('lavatory_id', $lavatory->id),
            ],
        ], [
            'booked_for.in' => 'Please pick one of the available times.',
            'booked_for.unique' => 'Sorry, that time has just been taken.',
        ]);

        if ($lavatory->status === 'out_of_service') {
            return back()->withErrors(['booked_for' => "{$lavatory->location} is out of service and can't be booked."]);
        }

        // one booking at a time so nobody hogs the lavatories
        $hasBooking = $request->user()->lavatoryBookings()->where('booked_for', '>=', now())->exists();

        if ($hasBooking) {
            return back()->withErrors(['booked_for' => 'You already have a booking. Cancel it first if you want a different time.']);
        }

        $lavatory->bookings()->create([
            'user_id' => $request->user()->id,
            'booked_for' => $validated['booked_for'],
        ]);

        $time = Carbon::parse($validated['booked_for'])->format('H:i');

        return redirect()->route('lavatories.index')->with('status', "Booked {$lavatory->location} for {$time}.");
    }

    public function destroy(Request $request, LavatoryBooking $booking): RedirectResponse
    {
        // you can only cancel your own booking
        abort_if($booking->user_id !== $request->user()->id, 403);

        $booking->delete();

        return redirect()->route('lavatories.index')->with('status', 'Booking cancelled.');
    }
}

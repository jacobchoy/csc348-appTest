<?php

namespace App\Http\Controllers;

use App\Models\Lavatory;
use App\Models\LavatoryBooking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LavatoryController extends Controller
{
    public function index(): View
    {
        $lavatories = Lavatory::with([
            'latestLog',
            'comments.user',
            'bookings' => fn ($query) => $query->where('booked_for', '>=', now())->orderBy('booked_for'),
        ])
            ->orderBy('location')
            ->get();

        $slots = LavatoryBooking::upcomingSlots();

        return view('lavatories.index', compact('lavatories', 'slots'));
    }

    // the lavatory page calls this every few seconds to keep the statuses up to date
    public function statuses(): JsonResponse
    {
        $lavatories = Lavatory::with('latestLog')->get()->map(fn (Lavatory $lavatory) => [
            'id' => $lavatory->id,
            'status' => $lavatory->status,
            'label' => ucfirst(str_replace('_', ' ', $lavatory->status)),
            'wait_time_minutes' => $lavatory->latestLog?->wait_time_minutes ?? 0,
            'updated' => $lavatory->updated_at->diffForHumans(),
        ]);

        return response()->json($lavatories);
    }

    public function updateStatus(Request $request, Lavatory $lavatory): RedirectResponse
    {
        Gate::authorize('update', $lavatory);

        $validated = $request->validate([
            'status' => ['required', 'in:vacant,occupied,out_of_service'],
            'wait_time_minutes' => ['required', 'integer', 'min:0', 'max:60'],
        ]);

        $lavatory->update(['status' => $validated['status']]);

        // keep a log of every change and who made it
        $lavatory->lavatoryLogs()->create([
            'user_id' => $request->user()->id,
            'status' => $validated['status'],
            'wait_time_minutes' => $validated['wait_time_minutes'],
        ]);

        return redirect()->route('lavatories.index')->with('status', "{$lavatory->location} updated.");
    }
}

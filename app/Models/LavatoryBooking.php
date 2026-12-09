<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LavatoryBooking extends Model
{
    protected $fillable = [
        'lavatory_id',
        'user_id',
        'booked_for',
    ];

    protected function casts(): array
    {
        return [
            'booked_for' => 'datetime',
        ];
    }

    // the next 8 slots, 15 mins each (so the next 2 hours), starting at the next quarter hour
    public static function upcomingSlots(): array
    {
        $start = now()->ceilMinutes(15);

        $slots = [];
        for ($i = 0; $i < 8; $i++) {
            $slots[] = $start->copy()->addMinutes($i * 15);
        }

        return $slots;
    }

    public function lavatory(): BelongsTo
    {
        return $this->belongsTo(Lavatory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

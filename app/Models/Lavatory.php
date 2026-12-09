<?php

namespace App\Models;

use Database\Factories\LavatoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Lavatory extends Model
{
    /** @use HasFactory<LavatoryFactory> */
    use HasFactory;

    protected $fillable = [
        'location',
        'status',
        'gender_type',
    ];

    /**
     * Get the lavatory's status logs
     */
    public function lavatoryLogs(): HasMany
    {
        return $this->hasMany(LavatoryLog::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(LavatoryBooking::class);
    }

    // just the newest log, used for the current wait time
    public function latestLog(): HasOne
    {
        return $this->hasOne(LavatoryLog::class)->latestOfMany();
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}

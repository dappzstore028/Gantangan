<?php

namespace App\Models;

use App\Enums\EventStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'location', 'latitude', 'longitude',
        'held_at', 'registration_deadline', 'status', 'description',
    ];

    protected function casts(): array
    {
        return [
            'held_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'status' => EventStatus::class,
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function isRegistrationOpen(): bool
    {
        return $this->status === EventStatus::Open
            && $this->registration_deadline->isFuture();
    }
}

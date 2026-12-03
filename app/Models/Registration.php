<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id', 'user_id', 'bird_class_id', 'bird_name',
        'status', 'gantangan_number',
    ];

    protected function casts(): array
    {
        return ['status' => RegistrationStatus::class];
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', RegistrationStatus::Approved);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function birdClass(): BelongsTo
    {
        return $this->belongsTo(BirdClass::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }
}

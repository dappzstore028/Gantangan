<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Collection;

class LeaderboardService
{
    /**
     * Peringkat burung per kelas, diurutkan dari rata-rata skor juri tertinggi.
     *
     * @return Collection<string, Collection>
     */
    public function forEvent(Event $event): Collection
    {
        return $event->registrations()
            ->approved()
            ->with(['user', 'birdClass'])
            ->withAvg('scores as average_score', 'total')
            ->withCount('scores')
            ->get()
            ->filter(fn ($registration) => $registration->scores_count > 0)
            ->sortByDesc('average_score')
            ->groupBy(fn ($registration) => $registration->birdClass->name)
            ->map(fn (Collection $group) => $group->values())
            ->sortKeys();
    }
}

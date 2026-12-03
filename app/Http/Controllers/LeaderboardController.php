<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\LeaderboardService;

class LeaderboardController extends Controller
{
    public function show(Event $event, LeaderboardService $leaderboard)
    {
        return view('leaderboard.show', [
            'event' => $event,
            'rankings' => $leaderboard->forEvent($event),
        ]);
    }
}

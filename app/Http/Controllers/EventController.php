<?php

namespace App\Http\Controllers;

use App\Models\BirdClass;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        return view('events.index', [
            'events' => Event::withCount('registrations')->orderByDesc('held_at')->paginate(9),
        ]);
    }

    public function show(Event $event)
    {
        $myRegistrations = auth()->check()
            ? $event->registrations()->with('birdClass')->where('user_id', auth()->id())->get()
            : collect();

        return view('events.show', [
            'event' => $event->loadCount('registrations'),
            'classes' => BirdClass::orderBy('name')->get(),
            'myRegistrations' => $myRegistrations,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Event;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'events' => Event::withCount('registrations')->orderBy('held_at')->take(3)->get(),
        ]);
    }
}

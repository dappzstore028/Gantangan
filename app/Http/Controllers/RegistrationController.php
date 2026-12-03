<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Event;
use App\Models\Registration;

class RegistrationController extends Controller
{
    public function index()
    {
        return view('registrations.index', [
            'registrations' => auth()->user()->registrations()
                ->with(['event', 'birdClass'])->latest()->get(),
        ]);
    }

    public function store(StoreRegistrationRequest $request, Event $event)
    {
        if (! $event->isRegistrationOpen()) {
            return back()->withErrors(['bird_name' => 'Pendaftaran untuk lomba ini sudah ditutup.']);
        }

        $event->registrations()->create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('registrations.index')
            ->with('status', 'Pendaftaran terkirim. Tunggu persetujuan panitia untuk mendapat nomor gantangan.');
    }

    public function destroy(Registration $registration)
    {
        abort_unless($registration->user_id === auth()->id(), 403);

        if ($registration->status->value !== 'pending') {
            return back()->withErrors(['registration' => 'Hanya pendaftaran yang masih menunggu yang bisa dibatalkan.']);
        }

        $registration->delete();

        return back()->with('status', 'Pendaftaran dibatalkan.');
    }
}

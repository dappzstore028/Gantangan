<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Http\Requests\StoreScoreRequest;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Score;

class JudgeController extends Controller
{
    public function show(Event $event)
    {
        abort_unless($event->status === EventStatus::Judging, 403, 'Lomba ini tidak sedang dalam tahap penjurian.');

        $registrations = $event->registrations()->approved()
            ->with(['birdClass', 'scores' => fn ($q) => $q->where('judge_id', auth()->id())])
            ->orderBy('gantangan_number')
            ->get();

        return view('judge.show', compact('event', 'registrations'));
    }

    public function store(StoreScoreRequest $request, Registration $registration)
    {
        abort_unless($registration->event->status === EventStatus::Judging, 403, 'Penjurian belum dibuka atau sudah selesai.');
        abort_unless($registration->status->value === 'approved', 403);

        $data = $request->validated();

        Score::updateOrCreate(
            ['registration_id' => $registration->id, 'judge_id' => $request->user()->id],
            $data + ['total' => Score::computeTotal($data['suara'], $data['irama'], $data['durasi'], $data['gaya'])]
        );

        return back()->with('status', "Skor gantangan #{$registration->gantangan_number} tersimpan.");
    }
}

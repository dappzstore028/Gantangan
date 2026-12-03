<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index(Event $event)
    {
        return view('admin.registrations.index', [
            'event' => $event,
            'registrations' => $event->registrations()
                ->with(['user', 'birdClass'])->orderBy('created_at')->get(),
        ]);
    }

    public function approve(Registration $registration)
    {
        if ($registration->status === RegistrationStatus::Approved) {
            return back();
        }

        // Nomor gantangan diberikan berurutan per lomba; transaksi menjaga nomor tidak ganda.
        DB::transaction(function () use ($registration) {
            $next = (int) Registration::where('event_id', $registration->event_id)->max('gantangan_number') + 1;

            $registration->update([
                'status' => RegistrationStatus::Approved,
                'gantangan_number' => $next,
            ]);
        });

        return back()->with('status', "Disetujui dengan nomor gantangan #{$registration->gantangan_number}.");
    }

    public function reject(Registration $registration)
    {
        $registration->update(['status' => RegistrationStatus::Rejected, 'gantangan_number' => null]);

        return back()->with('status', 'Pendaftaran ditolak.');
    }
}

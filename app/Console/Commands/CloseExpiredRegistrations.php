<?php

namespace App\Console\Commands;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Console\Command;

class CloseExpiredRegistrations extends Command
{
    protected $signature = 'gantangan:close-registrations';

    protected $description = 'Pindahkan lomba ke tahap penjurian jika batas pendaftaran sudah lewat';

    public function handle(): int
    {
        $count = Event::where('status', EventStatus::Open)
            ->where('registration_deadline', '<', now())
            ->update(['status' => EventStatus::Judging]);

        $this->info("{$count} lomba dipindahkan ke tahap penjurian.");

        return self::SUCCESS;
    }
}

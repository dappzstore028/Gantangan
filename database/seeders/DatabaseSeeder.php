<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Enums\RegistrationStatus;
use App\Models\BirdClass;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Admin Gantangan', 'email' => 'admin@gantangan.test']);
        User::factory()->juri()->create(['name' => 'Juri Satu', 'email' => 'juri1@gantangan.test']);
        User::factory()->juri()->create(['name' => 'Juri Dua', 'email' => 'juri2@gantangan.test']);
        $peserta = collect([
            ['Pak Harun', 'harun@gantangan.test'],
            ['Bu Sari', 'sari@gantangan.test'],
            ['Bang Dedi', 'dedi@gantangan.test'],
        ])->map(fn ($p) => User::factory()->create(['name' => $p[0], 'email' => $p[1]]));

        $kelas = collect([
            ['Murai Batu', 'Kelas murai batu dewasa'],
            ['Lovebird', 'Kelas lovebird konslet'],
            ['Kenari', 'Kelas kenari gacor'],
            ['Cucak Hijau', 'Kelas cucak hijau'],
        ])->map(fn ($k) => BirdClass::create(['name' => $k[0], 'description' => $k[1]]));

        $buka = Event::factory()->create([
            'name' => 'Piala Bertuah Riau',
            'location' => 'Lapangan Purna MTQ, Pekanbaru',
            'latitude' => 0.5333, 'longitude' => 101.4500,
            'status' => EventStatus::Open,
            'description' => 'Lomba kicau terbuka se-Riau. Daftar sebelum batas waktu, nomor gantangan dibagikan setelah disetujui panitia.',
        ]);
        $juri = Event::factory()->judging()->create([
            'name' => 'Seri Murai Lancang Kuning',
            'location' => 'GOR Tuanku Tambusai, Pekanbaru',
            'registration_deadline' => now()->subDays(2),
            'held_at' => now()->addDay(),
        ]);

        foreach ($peserta as $i => $user) {
            Registration::create([
                'event_id' => $buka->id, 'user_id' => $user->id,
                'bird_class_id' => $kelas[$i % 3]->id, 'bird_name' => 'Si '.['Jago', 'Kuning', 'Petir'][$i],
                'status' => RegistrationStatus::Pending,
            ]);
            Registration::create([
                'event_id' => $juri->id, 'user_id' => $user->id,
                'bird_class_id' => $kelas[0]->id, 'bird_name' => ['Raja', 'Ratu', 'Panglima'][$i],
                'status' => RegistrationStatus::Approved, 'gantangan_number' => $i + 1,
            ]);
        }
    }
}

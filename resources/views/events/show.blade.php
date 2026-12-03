@extends('layouts.app')
@section('title', $event->name)

@push('head')
    @if ($event->latitude && $event->longitude)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    @endif
@endpush

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2 space-y-6">
        <div>
            <span class="badge">{{ $event->status->label() }}</span>
            <h1 class="mt-2 text-3xl font-extrabold">{{ $event->name }}</h1>
            <p class="mt-1 text-ink/70">{{ $event->location }}</p>
        </div>

        <dl class="panel grid gap-3 text-sm sm:grid-cols-3">
            <div><dt class="font-semibold">Hari lomba</dt><dd>{{ $event->held_at->translatedFormat('d F Y, H:i') }}</dd></div>
            <div><dt class="font-semibold">Batas pendaftaran</dt><dd>{{ $event->registration_deadline->translatedFormat('d F Y, H:i') }}</dd></div>
            <div><dt class="font-semibold">Terdaftar</dt><dd>{{ $event->registrations_count }} burung</dd></div>
        </dl>

        @if ($event->description)
            <p class="max-w-prose leading-relaxed">{{ $event->description }}</p>
        @endif

        @if ($event->latitude && $event->longitude)
            <div id="map" class="h-64 rounded-lg border border-ink/15" role="img" aria-label="Peta lokasi {{ $event->location }}"></div>
        @endif

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('leaderboard.show', $event) }}" class="btn">Papan skor</a>
            @auth
                @if (auth()->user()->hasRole(\App\Enums\Role::Juri) && $event->status === \App\Enums\EventStatus::Judging)
                    <a href="{{ route('judge.show', $event) }}" class="btn-alt">Beri penilaian</a>
                @endif
                @if (auth()->user()->hasRole(\App\Enums\Role::Admin))
                    <a href="{{ route('admin.registrations.index', $event) }}" class="btn-alt">Kelola pendaftaran</a>
                    <a href="{{ route('admin.events.edit', $event) }}" class="btn-alt">Ubah lomba</a>
                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus lomba ini beserta pendaftarannya?')">
                        @csrf @method('DELETE') <button class="btn-danger">Hapus</button>
                    </form>
                @endif
            @endauth
        </div>
    </div>

    <aside>
        @guest
            <div class="panel">
                <h2 class="font-extrabold">Ikut lomba ini</h2>
                <p class="mt-1 text-sm text-ink/70">Masuk sebagai peserta untuk mendaftarkan burungmu.</p>
                <a href="{{ route('login') }}" class="btn mt-3 w-full">Masuk</a>
            </div>
        @else
            @if (auth()->user()->hasRole(\App\Enums\Role::Peserta))
                <div class="panel">
                    <h2 class="font-extrabold">Daftarkan burung</h2>
                    @if ($event->isRegistrationOpen())
                        <form method="POST" action="{{ route('registrations.store', $event) }}" class="mt-3 space-y-3">
                            @csrf
                            <div>
                                <label class="label" for="bird_name">Nama burung</label>
                                <input class="field" id="bird_name" name="bird_name" value="{{ old('bird_name') }}" required>
                                @error('bird_name') <p class="err">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="label" for="bird_class_id">Kelas</label>
                                <select class="field" id="bird_class_id" name="bird_class_id" required>
                                    <option value="">Pilih kelas</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}" @selected(old('bird_class_id') == $class->id)>{{ $class->name }}</option>
                                    @endforeach
                                </select>
                                @error('bird_class_id') <p class="err">{{ $message }}</p> @enderror
                            </div>
                            <button class="btn w-full">Kirim pendaftaran</button>
                        </form>
                    @else
                        <p class="mt-2 text-sm text-ink/70">Pendaftaran untuk lomba ini sudah ditutup.</p>
                    @endif

                    @if ($myRegistrations->isNotEmpty())
                        <h3 class="mt-5 text-sm font-semibold">Burungmu di lomba ini</h3>
                        <ul class="mt-2 space-y-1 text-sm">
                            @foreach ($myRegistrations as $r)
                                <li>{{ $r->bird_name }} ({{ $r->birdClass->name }}) · <span class="badge">{{ $r->status->label() }}</span></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif
        @endguest
    </aside>
</div>
@endsection

@push('scripts')
    @if ($event->latitude && $event->longitude)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const pos = [{{ (float) $event->latitude }}, {{ (float) $event->longitude }}];
            const map = L.map('map').setView(pos, 15);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            L.marker(pos).addTo(map).bindPopup(@json($event->location));
        </script>
    @endif
@endpush

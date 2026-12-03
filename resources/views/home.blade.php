@extends('layouts.app')

@section('content')
<section class="pb-10">
    {{-- Rel gantangan: tiap tag adalah nomor gantangan yang menggantung --}}
    <div class="relative mb-8 h-24" aria-hidden="true">
        <div class="absolute inset-x-0 top-3 h-1.5 rounded bg-bark"></div>
        @foreach ([3, 7, 12, 18, 24] as $i => $n)
            <div class="absolute top-4 flex flex-col items-center" style="left: {{ 6 + $i * 20 }}%">
                <span class="h-6 w-px bg-bark"></span>
                <span class="flex h-12 w-12 items-center justify-center rounded-md {{ $i === 2 ? 'bg-canary' : 'bg-white border border-ink/20' }} text-lg font-extrabold">{{ $n }}</span>
            </div>
        @endforeach
    </div>
    <h1 class="max-w-2xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">Daftar, digantang, dinilai juri, peringkat tampil langsung.</h1>
    <p class="mt-4 max-w-xl text-lg text-ink/75">Gantangan mengurus lomba burung berkicau dari pendaftaran peserta sampai papan skor akhir, tanpa kertas rekap.</p>
    <div class="mt-6 flex gap-3">
        <a href="{{ route('events.index') }}" class="btn">Lihat lomba</a>
        @guest <a href="{{ route('register') }}" class="btn-alt">Daftar sebagai peserta</a> @endguest
    </div>
</section>

<section>
    <h2 class="mb-4 text-xl font-extrabold">Lomba terdekat</h2>
    <div class="grid gap-4 sm:grid-cols-3">
        @forelse ($events as $event)
            <a href="{{ route('events.show', $event) }}" class="panel block hover:border-moss">
                <span class="badge">{{ $event->status->label() }}</span>
                <h3 class="mt-2 font-extrabold">{{ $event->name }}</h3>
                <p class="text-sm text-ink/70">{{ $event->location }}</p>
                <p class="mt-2 text-sm">{{ $event->held_at->translatedFormat('l, d F Y') }}</p>
                <p class="text-sm text-ink/70">{{ $event->registrations_count }} burung terdaftar</p>
            </a>
        @empty
            <p class="text-ink/70">Belum ada lomba. Admin bisa membuat lomba pertama dari menu "Buat lomba".</p>
        @endforelse
    </div>
</section>
@endsection

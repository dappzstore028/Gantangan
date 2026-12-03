@extends('layouts.app')
@section('title', 'Daftar lomba')
@section('content')
<h1 class="mb-6 text-3xl font-extrabold">Lomba</h1>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($events as $event)
        <a href="{{ route('events.show', $event) }}" class="panel block hover:border-moss">
            <span class="badge">{{ $event->status->label() }}</span>
            <h2 class="mt-2 text-lg font-extrabold">{{ $event->name }}</h2>
            <p class="text-sm text-ink/70">{{ $event->location }}</p>
            <p class="mt-2 text-sm">{{ $event->held_at->translatedFormat('d F Y, H:i') }}</p>
            <p class="text-sm text-ink/70">{{ $event->registrations_count }} burung terdaftar</p>
        </a>
    @empty
        <p>Belum ada lomba yang dijadwalkan.</p>
    @endforelse
</div>
<div class="mt-6">{{ $events->links() }}</div>
@endsection

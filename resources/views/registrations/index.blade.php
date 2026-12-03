@extends('layouts.app')
@section('title', 'Pendaftaran saya')
@section('content')
<h1 class="mb-6 text-3xl font-extrabold">Pendaftaran saya</h1>
<div class="space-y-3">
    @forelse ($registrations as $r)
        <div class="panel flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="font-extrabold">{{ $r->bird_name }} <span class="font-normal text-ink/70">· {{ $r->birdClass->name }}</span></p>
                <a href="{{ route('events.show', $r->event) }}" class="text-sm text-moss underline">{{ $r->event->name }}</a>
                <p class="text-sm text-ink/70">{{ $r->event->held_at->translatedFormat('d F Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                @if ($r->gantangan_number)
                    <span class="flex h-10 w-10 items-center justify-center rounded-md bg-canary font-extrabold" title="Nomor gantangan">{{ $r->gantangan_number }}</span>
                @endif
                <span class="badge">{{ $r->status->label() }}</span>
                @if ($r->status === \App\Enums\RegistrationStatus::Pending)
                    <form method="POST" action="{{ route('registrations.destroy', $r) }}" onsubmit="return confirm('Batalkan pendaftaran ini?')">
                        @csrf @method('DELETE') <button class="btn-danger">Batalkan</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="panel">Kamu belum mendaftarkan burung. <a class="font-semibold text-moss underline" href="{{ route('events.index') }}">Pilih lomba</a> untuk mulai.</p>
    @endforelse
</div>
@endsection

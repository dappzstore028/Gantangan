@extends('layouts.app')
@section('title', 'Penjurian '.$event->name)
@section('content')
<a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-moss underline">&larr; {{ $event->name }}</a>
<h1 class="mt-2 text-3xl font-extrabold">Penjurian</h1>
<p class="mb-6 text-sm text-ink/70">Nilai tiap kriteria 1-100. Bobot: suara 30%, irama 30%, durasi 20%, gaya 20%. Menyimpan ulang akan memperbarui nilaimu.</p>

<div class="space-y-4">
@forelse ($registrations as $r)
    @php($mine = $r->scores->first())
    <form method="POST" action="{{ route('judge.scores.store', $r) }}" class="panel">
        @csrf
        <div class="mb-3 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-md bg-canary font-extrabold">{{ $r->gantangan_number }}</span>
            <div>
                <p class="font-extrabold">{{ $r->bird_name }}</p>
                <p class="text-sm text-ink/70">{{ $r->birdClass->name }}</p>
            </div>
            @if ($mine) <span class="badge ml-auto">Nilaimu: {{ $mine->total }}</span> @endif
        </div>
        <div class="grid gap-3 sm:grid-cols-5">
            @foreach (['suara', 'irama', 'durasi', 'gaya'] as $field)
                <div>
                    <label class="label" for="{{ $field }}-{{ $r->id }}">{{ ucfirst($field) }}</label>
                    <input class="field" id="{{ $field }}-{{ $r->id }}" type="number" min="1" max="100" name="{{ $field }}" value="{{ $mine?->$field }}" required>
                </div>
            @endforeach
            <div class="flex items-end"><button class="btn w-full">Simpan skor</button></div>
        </div>
        <input class="field" name="notes" placeholder="Catatan (opsional)" value="{{ $mine?->notes }}" maxlength="500">
    </form>
@empty
    <p class="panel">Belum ada peserta yang disetujui di lomba ini.</p>
@endforelse
</div>
@if ($errors->any() && ! $errors->has('registration'))
    <ul class="mt-4 list-disc pl-5 text-sm text-red-700">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
@endif
@endsection

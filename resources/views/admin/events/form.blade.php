@extends('layouts.app')
@section('title', $event->exists ? 'Ubah lomba' : 'Buat lomba')
@section('content')
<div class="panel mx-auto max-w-2xl">
    <h1 class="text-2xl font-extrabold">{{ $event->exists ? 'Ubah lomba' : 'Buat lomba' }}</h1>
    <form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="mt-4 space-y-4">
        @csrf
        @if ($event->exists) @method('PUT') @endif

        <div>
            <label class="label" for="name">Nama lomba</label>
            <input class="field" id="name" name="name" value="{{ old('name', $event->name) }}" required>
            @error('name') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="location">Lokasi</label>
            <input class="field" id="location" name="location" value="{{ old('location', $event->location) }}" required>
            @error('location') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="latitude">Lintang (opsional)</label>
                <input class="field" id="latitude" name="latitude" inputmode="decimal" value="{{ old('latitude', $event->latitude) }}">
                @error('latitude') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="longitude">Bujur (opsional)</label>
                <input class="field" id="longitude" name="longitude" inputmode="decimal" value="{{ old('longitude', $event->longitude) }}">
                @error('longitude') <p class="err">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="held_at">Hari lomba</label>
                <input class="field" id="held_at" type="datetime-local" name="held_at" value="{{ old('held_at', $event->held_at?->format('Y-m-d\TH:i')) }}" required>
                @error('held_at') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="registration_deadline">Batas pendaftaran</label>
                <input class="field" id="registration_deadline" type="datetime-local" name="registration_deadline" value="{{ old('registration_deadline', $event->registration_deadline?->format('Y-m-d\TH:i')) }}" required>
                @error('registration_deadline') <p class="err">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label class="label" for="status">Tahap lomba</label>
            <select class="field" id="status" name="status">
                @foreach (\App\Enums\EventStatus::cases() as $s)
                    <option value="{{ $s->value }}" @selected(old('status', $event->status?->value) === $s->value)>{{ $s->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label" for="description">Deskripsi</label>
            <textarea class="field" id="description" name="description" rows="4">{{ old('description', $event->description) }}</textarea>
            @error('description') <p class="err">{{ $message }}</p> @enderror
        </div>
        <button class="btn">Simpan lomba</button>
    </form>
</div>
@endsection

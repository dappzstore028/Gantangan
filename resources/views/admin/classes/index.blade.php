@extends('layouts.app')
@section('title', 'Kelas burung')
@section('content')
<h1 class="mb-6 text-3xl font-extrabold">Kelas burung</h1>
<div class="grid gap-6 md:grid-cols-3">
    <form method="POST" action="{{ route('admin.classes.store') }}" class="panel space-y-3 md:col-span-1 self-start">
        @csrf
        <div>
            <label class="label" for="name">Nama kelas</label>
            <input class="field" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="description">Keterangan</label>
            <input class="field" id="description" name="description" value="{{ old('description') }}">
        </div>
        <button class="btn w-full">Tambah kelas</button>
    </form>
    <div class="md:col-span-2 space-y-2">
        @forelse ($classes as $c)
            <div class="panel flex items-center justify-between">
                <div>
                    <p class="font-extrabold">{{ $c->name }}</p>
                    <p class="text-sm text-ink/70">{{ $c->description }} · {{ $c->registrations_count }} pendaftaran</p>
                </div>
                <form method="POST" action="{{ route('admin.classes.destroy', $c) }}" onsubmit="return confirm('Hapus kelas {{ $c->name }}?')">
                    @csrf @method('DELETE') <button class="btn-danger">Hapus</button>
                </form>
            </div>
        @empty
            <p class="panel">Belum ada kelas. Tambahkan kelas pertama, misalnya Murai Batu.</p>
        @endforelse
    </div>
</div>
@endsection

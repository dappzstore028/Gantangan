@extends('layouts.app')
@section('title', 'Pendaftaran '.$event->name)
@section('content')
<a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-moss underline">&larr; {{ $event->name }}</a>
<h1 class="mt-2 mb-6 text-3xl font-extrabold">Kelola pendaftaran</h1>
<div class="overflow-x-auto rounded-lg border border-ink/15 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="bg-mist">
            <tr><th class="px-4 py-2">Burung</th><th class="px-4 py-2">Kelas</th><th class="px-4 py-2">Pemilik</th><th class="px-4 py-2">Status</th><th class="px-4 py-2">Gantangan</th><th class="px-4 py-2"></th></tr>
        </thead>
        <tbody>
        @forelse ($registrations as $r)
            <tr class="border-t border-ink/10">
                <td class="px-4 py-2 font-semibold">{{ $r->bird_name }}</td>
                <td class="px-4 py-2">{{ $r->birdClass->name }}</td>
                <td class="px-4 py-2">{{ $r->user->name }}</td>
                <td class="px-4 py-2"><span class="badge">{{ $r->status->label() }}</span></td>
                <td class="px-4 py-2">{{ $r->gantangan_number ? '#'.$r->gantangan_number : '-' }}</td>
                <td class="px-4 py-2">
                    <div class="flex gap-2">
                        @if ($r->status !== \App\Enums\RegistrationStatus::Approved)
                            <form method="POST" action="{{ route('admin.registrations.approve', $r) }}">@csrf @method('PATCH') <button class="btn">Setujui</button></form>
                        @endif
                        @if ($r->status !== \App\Enums\RegistrationStatus::Rejected)
                            <form method="POST" action="{{ route('admin.registrations.reject', $r) }}">@csrf @method('PATCH') <button class="btn-danger">Tolak</button></form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-6 text-center">Belum ada pendaftaran.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection

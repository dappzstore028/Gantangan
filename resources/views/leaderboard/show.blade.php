@extends('layouts.app')
@section('title', 'Papan skor '.$event->name)
@section('content')
<a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-moss underline">&larr; {{ $event->name }}</a>
<h1 class="mt-2 mb-6 text-3xl font-extrabold">Papan skor</h1>

@forelse ($rankings as $className => $rows)
    <section class="mb-8">
        <h2 class="mb-2 text-xl font-extrabold">{{ $className }}</h2>
        <div class="overflow-x-auto rounded-lg border border-ink/15 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-mist text-ink">
                    <tr>
                        <th class="px-4 py-2">Peringkat</th>
                        <th class="px-4 py-2">Gantangan</th>
                        <th class="px-4 py-2">Burung</th>
                        <th class="px-4 py-2">Pemilik</th>
                        <th class="px-4 py-2 text-right">Rata-rata skor</th>
                        <th class="px-4 py-2 text-right">Juri</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr class="border-t border-ink/10 {{ $loop->first ? 'bg-canary/25 font-semibold' : '' }}">
                            <td class="px-4 py-2">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2">#{{ $row->gantangan_number }}</td>
                            <td class="px-4 py-2">{{ $row->bird_name }}</td>
                            <td class="px-4 py-2">{{ $row->user->name }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format($row->average_score, 2) }}</td>
                            <td class="px-4 py-2 text-right">{{ $row->scores_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@empty
    <p class="panel">Belum ada skor masuk. Papan skor muncul setelah juri menilai minimal satu burung.</p>
@endforelse
@endsection

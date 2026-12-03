<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gantangan') · Gantangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { sans: ['"Bricolage Grotesque"', 'system-ui', 'sans-serif'] },
                colors: { ink: '#16251C', moss: '#2E5A3C', canary: '#F2C230', mist: '#ECF0E8', bark: '#7A5A3A' },
            } },
        };
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply inline-flex items-center justify-center rounded-md bg-moss px-4 py-2 text-sm font-semibold text-white hover:bg-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-moss; }
            .btn-alt { @apply inline-flex items-center justify-center rounded-md border border-ink/25 bg-white px-4 py-2 text-sm font-semibold text-ink hover:bg-mist; }
            .btn-danger { @apply inline-flex items-center justify-center rounded-md border border-red-300 bg-white px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-50; }
            .field { @apply mt-1 block w-full rounded-md border border-ink/25 bg-white px-3 py-2 text-sm focus:border-moss focus:outline-none focus:ring-2 focus:ring-moss/30; }
            .label { @apply block text-sm font-semibold text-ink; }
            .err { @apply mt-1 text-sm text-red-700; }
            .panel { @apply rounded-lg border border-ink/15 bg-white p-5; }
            .badge { @apply inline-block rounded px-2 py-0.5 text-xs font-semibold bg-mist text-ink; }
        }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-mist/60 font-sans text-ink antialiased">
<header class="border-b border-ink/15 bg-white">
    <nav class="mx-auto flex max-w-5xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3">
        <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-moss">Gantangan</a>
        <a href="{{ route('events.index') }}" class="text-sm font-semibold hover:text-moss">Lomba</a>
        @auth
            @if (auth()->user()->hasRole(\App\Enums\Role::Peserta))
                <a href="{{ route('registrations.index') }}" class="text-sm font-semibold hover:text-moss">Pendaftaran saya</a>
            @endif
            @if (auth()->user()->hasRole(\App\Enums\Role::Admin))
                <a href="{{ route('admin.events.create') }}" class="text-sm font-semibold hover:text-moss">Buat lomba</a>
                <a href="{{ route('admin.classes.index') }}" class="text-sm font-semibold hover:text-moss">Kelas burung</a>
            @endif
            <div class="ml-auto flex items-center gap-3 text-sm">
                <span>{{ auth()->user()->name }} <span class="badge">{{ auth()->user()->role->label() }}</span></span>
                <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn-alt">Keluar</button></form>
            </div>
        @else
            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('login') }}" class="btn-alt">Masuk</a>
                <a href="{{ route('register') }}" class="btn">Buat akun</a>
            </div>
        @endauth
    </nav>
</header>

<main class="mx-auto max-w-5xl px-4 py-8">
    @if (session('status'))
        <div class="mb-6 rounded-md border border-moss/30 bg-moss/10 px-4 py-3 text-sm font-semibold text-moss" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->has('registration') || $errors->has('class'))
        <div class="mb-6 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            {{ $errors->first('registration') ?: $errors->first('class') }}
        </div>
    @endif
    @yield('content')
</main>

<footer class="mx-auto max-w-5xl px-4 pb-10 text-sm text-ink/60">Gantangan · Personal project Laravel 13</footer>
@stack('scripts')
</body>
</html>

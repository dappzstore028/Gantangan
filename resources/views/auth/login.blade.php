@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="panel mx-auto max-w-md">
    <h1 class="text-2xl font-extrabold">Masuk</h1>
    <form method="POST" action="{{ route('login') }}" class="mt-4 space-y-4">
        @csrf
        <div>
            <label class="label" for="email">Email</label>
            <input class="field" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="password">Kata sandi</label>
            <input class="field" id="password" type="password" name="password" required>
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
        <button class="btn w-full">Masuk</button>
    </form>
    <p class="mt-4 text-sm">Belum punya akun? <a class="font-semibold text-moss underline" href="{{ route('register') }}">Buat akun peserta</a></p>
</div>
@endsection

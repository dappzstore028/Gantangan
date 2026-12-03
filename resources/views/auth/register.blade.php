@extends('layouts.app')
@section('title', 'Buat akun')
@section('content')
<div class="panel mx-auto max-w-md">
    <h1 class="text-2xl font-extrabold">Buat akun peserta</h1>
    <form method="POST" action="{{ route('register') }}" class="mt-4 space-y-4">
        @csrf
        <div>
            <label class="label" for="name">Nama</label>
            <input class="field" id="name" name="name" value="{{ old('name') }}" required autofocus>
            @error('name') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="email">Email</label>
            <input class="field" id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="password">Kata sandi (minimal 8 karakter)</label>
            <input class="field" id="password" type="password" name="password" required>
            @error('password') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="password_confirmation">Ulangi kata sandi</label>
            <input class="field" id="password_confirmation" type="password" name="password_confirmation" required>
        </div>
        <button class="btn w-full">Buat akun</button>
    </form>
</div>
@endsection

@extends('layouts.public')

@php($normal = $settings->isNormalMode())

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto max-w-md px-4 pt-16">
        <div class="card p-8">
            <h1 @class(['text-3xl font-black', 'uppercase' => ! $normal])>{{ $normal ? 'Masuk' : 'Lapor Diri Dulu' }}</h1>
            <p @class(['mt-2 text-sm', 'font-bold' => ! $normal, 'text-slate-600' => $normal])>
                {{ $normal ? 'Masuk untuk mengelola tulisan Anda.' : 'Khusus yang punya akun. Yang lain silakan nonton dari luar pagar.' }}
            </p>

            <form method="POST" action="{{ route('login') }}" class="mt-6 grid gap-4">
                @csrf
                <label class="grid gap-1 text-sm font-bold">
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-input">
                </label>
                <label class="grid gap-1 text-sm font-bold">
                    Password
                    <input type="password" name="password" required autocomplete="current-password" class="form-input">
                </label>
                @error('email')
                    <p class="text-sm font-bold text-alarm">{{ $message }}</p>
                @enderror
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" value="1" class="size-4 accent-black"> Ingat saya
                </label>
                <button type="submit" class="btn btn-primary w-full">Masuk</button>
            </form>

            @if ($settings->registration_enabled)
                <p class="mt-6 text-center text-sm">
                    Belum punya akun? <a href="{{ route('register') }}" class="font-bold underline">Daftar</a>
                </p>
            @endif
        </div>
    </div>
@endsection

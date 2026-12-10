@extends('layouts.public')

@php($normal = $settings->isNormalMode())

@section('title', 'Daftar')

@section('content')
    <div class="mx-auto max-w-md px-4 pt-16">
        <div class="card p-8">
            <h1 @class(['text-3xl font-black', 'uppercase' => ! $normal])>{{ $normal ? 'Daftar Akun' : 'Formulir Pendaftaran Warga Baru' }}</h1>
            <p @class(['mt-2 text-sm', 'font-bold' => ! $normal, 'text-slate-600' => $normal])>
                {{ $normal ? 'Buat akun untuk mulai menulis.' : 'Isi yang jujur. Kalau bohong, ya kami juga gak bakal ngecek.' }}
            </p>

            <form method="POST" action="{{ route('register') }}" class="mt-6 grid gap-4">
                @csrf
                @foreach ([
                    ['name', 'Nama', 'text', 'name'],
                    ['email', 'Email', 'email', 'username'],
                    ['password', 'Password', 'password', 'new-password'],
                    ['password_confirmation', 'Ulangi Password', 'password', 'new-password'],
                ] as [$field, $label, $type, $autocomplete])
                    <label class="grid gap-1 text-sm font-bold">
                        {{ $label }}
                        <input type="{{ $type }}" name="{{ $field }}" required autocomplete="{{ $autocomplete }}"
                               @if ($type !== 'password') value="{{ old($field) }}" @endif class="form-input">
                        @error($field)
                            <span class="text-alarm">{{ $message }}</span>
                        @enderror
                    </label>
                @endforeach
                <button type="submit" class="btn btn-primary w-full">Daftar</button>
            </form>

            <p class="mt-6 text-center text-sm">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-bold underline">Masuk</a>
            </p>
        </div>
    </div>
@endsection

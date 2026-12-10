@extends('layouts.public')

@php($normal = $settings->isNormalMode())

@section('title', $post->title)

@section('content')
    <article class="mx-auto max-w-3xl px-4 pt-10">
        <a href="{{ route('home') }}#artikel" class="inline-flex items-center gap-1 text-sm font-bold hover:underline">
            <i data-lucide="arrow-left" class="size-4"></i> {{ $normal ? 'Kembali ke beranda' : 'Balik ke depan (kalau masih betah)' }}
        </a>

        <header class="mt-6">
            <h1 @class(['text-3xl leading-tight sm:text-5xl', 'font-black uppercase' => ! $normal, 'font-bold tracking-tight text-slate-900' => $normal])>
                {{ $post->title }}
            </h1>
            <p @class(['mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-bold', 'text-slate-500' => $normal])>
                <span class="inline-flex items-center gap-1"><i data-lucide="user" class="size-4"></i> {{ $post->user->name }}</span>
                <span class="inline-flex items-center gap-1"><i data-lucide="calendar" class="size-4"></i> {{ $post->created_at->translatedFormat('d F Y') }}</span>
                <span class="inline-flex items-center gap-1"><i data-lucide="eye" class="size-4"></i>
                    {{ number_format($post->views_count, 0, ',', '.') }} {{ $normal ? 'kali dibaca' : 'orang kurang kerjaan' }}</span>
            </p>
            @if ($post->excerpt)
                <p @class(['mt-4 text-lg', 'border-l-8 border-stabilo pl-4 font-bold' => ! $normal, 'text-slate-600' => $normal])>{{ $post->excerpt }}</p>
            @endif
        </header>

        @if ($post->featuredImageUrl())
            <img src="{{ $post->featuredImageUrl() }}" alt="" class="card mt-8 aspect-video w-full object-cover p-0!">
        @endif

        <div @class(['article-body mt-8', 'text-slate-700' => $normal])>
            {!! $post->renderedContent() !!}
        </div>
    </article>

    @if ($otherPosts->isNotEmpty())
        <section class="mx-auto mt-16 max-w-3xl px-4">
            <h2 @class(['mb-4 text-2xl font-black', 'uppercase' => ! $normal])>{{ $normal ? 'Artikel Lainnya' : 'Tulisan Lain (Sama Aja Sih)' }}</h2>
            <div class="grid gap-4">
                @foreach ($otherPosts as $other)
                    <a href="{{ route('posts.show', $other) }}" class="card block p-4 hover:underline">
                        <span class="font-black">{{ $other->title }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection

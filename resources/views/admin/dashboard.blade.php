@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    @php($mode = $settings->active_mode)

    @can('manage-site')
        <section @class([
            'mb-8 flex flex-col gap-4 border-4 border-black p-6 shadow-brutal-lg sm:flex-row sm:items-center sm:justify-between',
            'bg-white' => $mode->isNormal(),
            'bg-alarm text-white' => ! $mode->isNormal(),
        ])>
            <div>
                <p class="text-sm font-bold uppercase opacity-80">Status Saat Ini</p>
                <p class="mt-1 text-2xl font-black uppercase sm:text-3xl">MODE {{ $mode->label() }}</p>
                <p class="font-bold">({{ $mode->description() }})</p>
            </div>
            <form method="POST" action="{{ route('admin.settings.mode') }}">
                @csrf
                @method('PATCH')
                @if ($mode->isNormal())
                    <input type="hidden" name="active_mode" value="{{ \App\Enums\SiteMode::Chaos->value }}">
                    <button type="submit" class="btn btn-danger text-lg"><i data-lucide="flame" class="size-5"></i> Kambuh Lagi (Kombo Tiga Dosa)</button>
                @else
                    <input type="hidden" name="active_mode" value="{{ \App\Enums\SiteMode::Normal->value }}">
                    <button type="submit" class="btn btn-primary text-lg"><i data-lucide="sparkles" class="size-5"></i> Tobat Sekarang (Mode Normal)</button>
                @endif
            </form>
        </section>
    @endcan

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Total Artikel', $stats['total'], 'files', 'bg-white'],
            ['Terbit', $stats['published'], 'send', 'bg-stabilo'],
            ['Draft', $stats['drafts'], 'pencil-line', 'bg-white'],
            ['Total Views', $stats['views'], 'eye', 'bg-spanduk text-white'],
        ] as [$label, $value, $icon, $color])
            <div class="card {{ $color }}! p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold uppercase">{{ $label }}</p>
                    <i data-lucide="{{ $icon }}" class="size-5"></i>
                </div>
                <p class="mt-2 text-4xl font-black">{{ number_format($value, 0, ',', '.') }}</p>
            </div>
        @endforeach
    </section>

    <section class="card mt-8">
        <div class="flex items-center justify-between gap-4 border-b-2 border-black px-5 py-3">
            <h2 class="font-black uppercase">Artikel Terakhir</h2>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm"><i data-lucide="plus" class="size-4"></i> Tulis Baru</a>
        </div>
        @forelse ($latestPosts as $post)
            <a href="{{ route('admin.posts.edit', $post) }}" class="flex items-center justify-between gap-4 border-b border-black/20 px-5 py-3 last:border-b-0 hover:bg-tulang">
                <span class="truncate font-bold">{{ $post->title }}</span>
                <span class="flex shrink-0 items-center gap-3 text-xs">
                    <x-admin.status-badge :status="$post->status" />
                    <span>{{ $post->created_at->diffForHumans() }}</span>
                </span>
            </a>
        @empty
            <p class="px-5 py-6 text-center">Belum ada artikel. Ayo nulis, jangan cuma ngatur jebakan.</p>
        @endforelse
    </section>
@endsection

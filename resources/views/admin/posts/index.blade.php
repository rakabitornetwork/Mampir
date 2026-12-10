@extends('admin.layout')

@section('title', 'Artikel')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="font-bold">{{ $posts->total() }} artikel. Pembacanya? Jangan ditanya.</p>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary"><i data-lucide="plus" class="size-4"></i> Tulis Artikel</a>
    </div>

    <div class="card overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="border-b-2 border-black bg-stabilo uppercase">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Views</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr class="border-b border-black/20 last:border-b-0">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if ($post->featuredImageUrl())
                                    <img src="{{ $post->featuredImageUrl() }}" alt="" class="size-10 shrink-0 border-2 border-black object-cover">
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate font-bold">{{ $post->title }}</p>
                                    <p class="text-xs opacity-70">/baca/{{ $post->slug }} · {{ $post->user->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3"><x-admin.status-badge :status="$post->status" /></td>
                        <td class="px-4 py-3">{{ number_format($post->views_count, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $post->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                @if ($post->isPublished())
                                    <a href="{{ route('posts.show', $post) }}" target="_blank" class="btn btn-secondary btn-sm" title="Lihat"><i data-lucide="external-link" class="size-4"></i></a>
                                @endif
                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-blue btn-sm" title="Edit"><i data-lucide="pencil" class="size-4"></i></a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
                                      onsubmit="return confirm('Yakin mau hapus artikel ini? Gak bisa dibalikin lho.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i data-lucide="trash-2" class="size-4"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center">Belum ada artikel. Kosong melompong kayak dompet akhir bulan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
@endsection

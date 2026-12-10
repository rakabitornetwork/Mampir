@extends('admin.layout')

@section('title', $post->exists ? 'Edit Artikel' : 'Tulis Artikel')

@section('content')
    <form method="POST" enctype="multipart/form-data"
          action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          class="grid gap-6 lg:grid-cols-[1fr_320px]">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <div class="card grid gap-5 p-6">
            <label class="grid gap-1 font-bold">
                Judul
                <input type="text" name="title" value="{{ old('title', $post->title) }}" required maxlength="255" class="form-input text-lg">
            </label>
            <label class="grid gap-1 font-bold">
                Slug <span class="text-xs font-normal opacity-70">Kosongkan biar dibuat otomatis dari judul.</span>
                <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" maxlength="255" class="form-input font-mono text-sm">
            </label>
            <label class="grid gap-1 font-bold">
                Ringkasan
                <textarea name="excerpt" rows="2" maxlength="500" class="form-input">{{ old('excerpt', $post->excerpt) }}</textarea>
            </label>
            <label class="grid gap-1 font-bold">
                Isi Artikel <span class="text-xs font-normal opacity-70">Mendukung Markdown: ## Judul, **tebal**, *miring*, - daftar, > kutipan.</span>
                <textarea name="content" rows="18" required class="form-input font-mono text-sm">{{ old('content', $post->content) }}</textarea>
            </label>
        </div>

        <div class="grid content-start gap-6">
            <div class="card grid gap-4 p-5">
                <label class="grid gap-1 font-bold">
                    Status
                    <select name="status" class="form-input">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $post->status?->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="btn btn-primary w-full"><i data-lucide="save" class="size-4"></i> Simpan</button>
                <a href="{{ route('admin.posts.index') }}" class="text-center text-sm underline">Batal</a>
            </div>

            <div class="card grid gap-3 p-5" x-data="{ preview: @js($post->featuredImageUrl()) }">
                <p class="font-bold">Gambar Unggulan</p>
                <template x-if="preview">
                    <img :src="preview" alt="" class="aspect-video w-full border-2 border-black object-cover">
                </template>
                <input type="file" name="featured_image" accept="image/jpeg,image/png,image/webp,image/gif"
                       @change="const file = $event.target.files[0]; if (file) preview = URL.createObjectURL(file)"
                       class="text-sm file:mr-3 file:border-2 file:border-black file:bg-stabilo file:px-3 file:py-1 file:font-bold">
                <p class="text-xs opacity-70">JPG, PNG, WEBP, atau GIF. Maks 2 MB.</p>
                @if ($post->featured_image)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="hidden" name="remove_featured_image" value="0">
                        <input type="checkbox" name="remove_featured_image" value="1" class="size-4 accent-black"> Hapus gambar ini
                    </label>
                @endif
            </div>
        </div>
    </form>
@endsection

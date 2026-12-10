<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    private const string UPLOAD_DISK = 'uploads';

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $user = $request->user();

        return view('admin.posts.index', [
            'posts' => Post::query()
                ->with('user')
                ->when(! $user->isAdmin(), fn ($query) => $query->whereBelongsTo($user))
                ->latest()
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Post::class);

        return view('admin.posts.form', [
            'post' => new Post(['status' => PostStatus::Draft]),
            'statuses' => PostStatus::cases(),
        ]);
    }

    public function store(SavePostRequest $request): RedirectResponse
    {
        $post = new Post($request->safe()->only(['title', 'excerpt', 'content', 'status']));
        $post->slug = Post::uniqueSlug($request->validated('slug') ?: $request->validated('title'));

        if ($request->hasFile('featured_image')) {
            $post->featured_image = $request->file('featured_image')->store('posts', self::UPLOAD_DISK);
        }

        $request->user()->posts()->save($post);

        return redirect()->route('admin.posts.index')
            ->with('status', 'Artikel berhasil disimpan. Semoga ada yang baca.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('admin.posts.form', [
            'post' => $post,
            'statuses' => PostStatus::cases(),
        ]);
    }

    public function update(SavePostRequest $request, Post $post): RedirectResponse
    {
        $post->fill($request->safe()->only(['title', 'excerpt', 'content', 'status']));
        $post->slug = Post::uniqueSlug($request->validated('slug') ?: $request->validated('title'), $post->id);

        if ($request->hasFile('featured_image') || $request->boolean('remove_featured_image')) {
            $this->deleteFeaturedImage($post);
            $post->featured_image = $request->file('featured_image')?->store('posts', self::UPLOAD_DISK);
        }

        $post->save();

        return redirect()->route('admin.posts.index')
            ->with('status', 'Artikel diperbarui. Revisi ke sekian, tetap belum sempurna.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $this->deleteFeaturedImage($post);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('status', 'Artikel dihapus. Gak ada yang nyadar kok, tenang.');
    }

    private function deleteFeaturedImage(Post $post): void
    {
        if ($post->featured_image) {
            Storage::disk(self::UPLOAD_DISK)->delete($post->featured_image);
        }
    }
}

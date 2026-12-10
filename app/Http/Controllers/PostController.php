<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Show a published post and count the visit.
     */
    public function show(Post $post): View
    {
        abort_unless($post->isPublished(), 404);

        Post::withoutTimestamps(fn () => $post->increment('views_count'));

        return view('post-detail', [
            'settings' => SiteSetting::current(),
            'post' => $post->load('user'),
            'otherPosts' => Post::query()->published()->whereKeyNot($post->id)->latest()->limit(3)->get(),
        ]);
    }
}

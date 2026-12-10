<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $posts = Post::query()->when(! $user->isAdmin(), fn ($query) => $query->whereBelongsTo($user));

        return view('admin.dashboard', [
            'settings' => SiteSetting::current(),
            'stats' => [
                'total' => (clone $posts)->count(),
                'published' => (clone $posts)->where('status', PostStatus::Published)->count(),
                'drafts' => (clone $posts)->where('status', PostStatus::Draft)->count(),
                'views' => (int) (clone $posts)->sum('views_count'),
            ],
            'latestPosts' => (clone $posts)->latest()->limit(5)->get(),
        ]);
    }
}

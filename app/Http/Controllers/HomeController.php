<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PricingTier;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the landing page.
     */
    public function index(): View
    {
        return view('welcome', [
            'settings' => SiteSetting::current(),
            'posts' => Post::query()->published()->with('user')->latest()->limit(6)->get(),
            'pricingTiers' => PricingTier::query()->ordered()->get(),
        ]);
    }
}

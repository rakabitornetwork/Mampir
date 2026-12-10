<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SiteMode;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingsRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => SiteSetting::current(),
            'modes' => SiteMode::cases(),
        ]);
    }

    public function update(UpdateSiteSettingsRequest $request): RedirectResponse
    {
        SiteSetting::current()->update($request->validated());

        return back()->with('status', 'Pengaturan disimpan. Pengunjung siap menderita (atau dimanja) sesuai pesanan.');
    }

    /**
     * Switch the active mode in one click from the dashboard.
     */
    public function updateMode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'active_mode' => ['required', Rule::enum(SiteMode::class)],
        ]);

        $mode = SiteMode::from($validated['active_mode']);

        SiteSetting::current()->update(['active_mode' => $mode]);

        return back()->with('status', $mode->isNormal()
            ? 'Website sudah tobat. Semoga istiqomah.'
            : 'Mode '.$mode->label().' aktif. Tobatnya cuma sebentar ternyata.');
    }
}

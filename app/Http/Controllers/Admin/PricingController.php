<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePricingTierRequest;
use App\Models\PricingTier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PricingController extends Controller
{
    public function index(): View
    {
        return view('admin.pricing.index', [
            'pricingTiers' => PricingTier::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pricing.form', [
            'pricingTier' => new PricingTier([
                'features' => [],
                'sort_order' => (int) PricingTier::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(SavePricingTierRequest $request): RedirectResponse
    {
        PricingTier::query()->create($request->validated());

        return redirect()->route('admin.pricing.index')
            ->with('status', 'Paket baru ditambahkan. Harganya gak masuk akal, pas.');
    }

    public function edit(PricingTier $pricingTier): View
    {
        return view('admin.pricing.form', ['pricingTier' => $pricingTier]);
    }

    public function update(SavePricingTierRequest $request, PricingTier $pricingTier): RedirectResponse
    {
        $pricingTier->update($request->validated());

        return redirect()->route('admin.pricing.index')
            ->with('status', 'Paket diperbarui. Tetap gak ada yang beli, tapi setidaknya rapi.');
    }

    public function destroy(PricingTier $pricingTier): RedirectResponse
    {
        $pricingTier->delete();

        return redirect()->route('admin.pricing.index')
            ->with('status', 'Paket dihapus. Toh emang gak laku.');
    }
}

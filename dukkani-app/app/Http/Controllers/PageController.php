<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Support\Money;
use App\Support\Phone;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Public marketing pages: the landing screen at the root URL, plus the terms
 * and privacy pages linked from signup, checkout, and the landing footer.
 */
class PageController extends Controller
{
    public function landing(): View|RedirectResponse
    {
        // The demo deployment always points at its sample store.
        if (config('app.demo_mode')) {
            $store = Store::where('status', 'active')->orderBy('id')->first();

            return $store
                ? redirect()->route('storefront.home', $store)
                : redirect()->route('login');
        }

        // Single-store deployments opt into a fixed root store. Self-serve
        // deployments always show the landing page, even if an old slug is
        // still set in the environment.
        if (! config('app.self_serve') && ($slug = config('app.default_store_slug'))) {
            return redirect()->route('storefront.home', ['store' => $slug]);
        }

        $support = (string) config('plans.support.whatsapp');
        $starter = (array) config('plans.plans.starter.price', []);

        return view('landing', [
            'selfServe' => (bool) config('app.self_serve'),
            // The public landing is pan-Arab, so it leads with the USD base
            // price. Local JOD/ILS/EGP prices are explained in the FAQ.
            'starterPrice' => (int) ($starter['USD'] ?? 39),
            'starterSymbol' => Money::symbol('USD'),
            'localPrices' => [
                'JOD' => (int) ($starter['JOD'] ?? 29),
                'ILS' => (int) ($starter['ILS'] ?? 131),
                'EGP' => (int) ($starter['EGP'] ?? 2200),
            ],
            'freeOrderLimit' => (int) (config('plans.plans.free.order_limit') ?? 15),
            'freeProductLimit' => (int) (config('plans.plans.free.product_limit') ?? 12),
            'trialDays' => (int) (config('plans.trial_days') ?? 3),
            'supportLink' => $support !== ''
                ? Phone::whatsappLink($support, 'مرحباً، عندي سؤال عن دكّاني.')
                : null,
        ]);
    }

    public function terms(): View
    {
        return view('legal.terms');
    }

    public function privacy(): View
    {
        return view('legal.privacy');
    }
}

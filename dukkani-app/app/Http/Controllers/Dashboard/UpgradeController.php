<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\PlanService;
use App\Support\Money;
use App\Support\Phone;
use Illuminate\View\View;

/**
 * The full upgrade screen: the trial → Free → Starter ladder, the local price,
 * and the manual payment details (CliQ / bank) with a prefilled WhatsApp link.
 */
class UpgradeController extends Controller
{
    public function __construct(private readonly PlanService $plans) {}

    public function show(): View
    {
        $store = auth()->user()->store()->firstOrFail();
        $starter = (array) config('plans.plans.starter', []);
        $prices = (array) ($starter['price'] ?? []);

        // Local prices exist for JOD, ILS, and EGP. Every other supported
        // currency uses the fixed USD base price instead of borrowing JOD.
        $currency = array_key_exists($store->currencyCode(), $prices)
            ? $store->currencyCode()
            : 'USD';
        $price = (int) ($prices[$currency] ?? 29);

        $supportNumber = (string) config('plans.support.whatsapp');
        $supportText = 'مرحباً، أود ترقية متجر "'.$store->name.'" إلى خطة Starter.';

        return view('dashboard.plans', [
            'store' => $store,
            'planUsage' => $this->plans->ordersUsage($store),
            'starterPrice' => $price,
            'symbol' => Money::symbol($currency),
            'priceCurrency' => $currency,
            'supportLink' => $supportNumber !== ''
                ? Phone::whatsappLink($supportNumber, $supportText, $store->dialCode())
                : null,
            'supportName' => (string) config('plans.support.name'),
            'billing' => (array) config('plans.billing', []),
            'trialDays' => (int) config('plans.trial_days', 3),
            'freeOrderLimit' => (int) config('plans.plans.free.order_limit', 15),
            'freeProductLimit' => (int) config('plans.plans.free.product_limit', 12),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\CurrencyManager;
use App\Services\LocaleManager;
use Illuminate\Support\Facades\Cookie;

class PreferencesController extends Controller
{
    public function locale(string $code, LocaleManager $locales)
    {
        abort_unless($locales->isActive($code), 404);

        session(['locale' => $code]);
        Cookie::queue('locale', $code, 60 * 24 * 365);

        return redirect()->back(fallback: route('home'));
    }

    public function currency(string $code, CurrencyManager $currencies)
    {
        $currency = $currencies->find($code);
        abort_unless($currency, 404);

        session(['currency' => $currency->code]);
        Cookie::queue('currency', $currency->code, 60 * 24 * 365);

        return redirect()->back(fallback: route('home'));
    }
}

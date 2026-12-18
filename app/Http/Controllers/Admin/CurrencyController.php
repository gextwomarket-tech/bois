<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Throwable;

class CurrencyController extends Controller
{
    public function index()
    {
        return view('admin.currencies.index', ['currencies' => Currency::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'alpha', 'size:3', 'unique:currencies,code'],
            'name' => ['required', 'string', 'max:60'],
            'symbol' => ['required', 'string', 'max:8'],
            'rate' => ['required', 'numeric', 'gt:0'],
            'decimals' => ['required', 'integer', 'between:0,4'],
        ]);
        $data['code'] = strtoupper($data['code']);
        $currency = Currency::create($data + ['is_active' => true, 'sort_order' => (int) Currency::max('sort_order') + 1]);
        ActivityLog::log('currency_created', "Devise ajoutée : {$currency->code}");

        return back()->with('success', 'Devise ajoutée.');
    }

    public function update(Request $request, Currency $currency)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'symbol' => ['required', 'string', 'max:8'],
            'rate' => ['required', 'numeric', 'gt:0'],
            'decimals' => ['required', 'integer', 'between:0,4'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        // La devise par défaut (base des prix) garde un taux de 1.
        if ($currency->is_default) {
            $data['rate'] = 1;
        }
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active') || $currency->is_default;
        $currency->update($data);
        ActivityLog::log('currency_updated', "Devise modifiée : {$currency->code}");

        return back()->with('success', 'Devise mise à jour.');
    }

    public function destroy(Currency $currency)
    {
        if ($currency->is_default) {
            return back()->withErrors(['currency' => 'Impossible de supprimer la devise par défaut.']);
        }
        $currency->delete();
        ActivityLog::log('currency_deleted', "Devise supprimée : {$currency->code}");

        return back()->with('success', 'Devise supprimée.');
    }

    /** Met à jour les taux depuis frankfurter.app (base = devise par défaut). */
    public function refreshRates()
    {
        $base = Currency::where('is_default', true)->first();
        if (! $base) {
            return back()->withErrors(['currency' => 'Aucune devise par défaut.']);
        }

        try {
            $response = Http::timeout(8)->get('https://api.frankfurter.app/latest', ['from' => $base->code]);
            $rates = $response->successful() ? ($response->json('rates') ?? []) : [];
        } catch (Throwable) {
            $rates = [];
        }

        if (! $rates) {
            return back()->withErrors(['currency' => 'Service de taux indisponible. Modifiez les taux manuellement.']);
        }

        $count = 0;
        foreach (Currency::where('is_default', false)->get() as $currency) {
            if (isset($rates[$currency->code])) {
                $currency->update(['rate' => $rates[$currency->code]]);
                $count++;
            }
        }
        ActivityLog::log('currency_rates_refreshed', "Taux de change actualisés ({$count})");

        return back()->with('success', "{$count} taux actualisé(s).");
    }
}

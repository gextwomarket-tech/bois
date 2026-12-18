<?php

namespace App\Services;

use App\Models\Currency;
use Illuminate\Support\Collection;
use Throwable;

class CurrencyManager
{
    private ?Collection $active = null;
    private ?Currency $current = null;

    public function active(): Collection
    {
        if ($this->active === null) {
            try {
                $this->active = Currency::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
            } catch (Throwable) {
                $this->active = collect();
            }

            if ($this->active->isEmpty()) {
                $this->active = collect([new Currency([
                    'code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'rate' => 1, 'decimals' => 2,
                    'is_active' => true, 'is_default' => true,
                ])]);
            }
        }

        return $this->active;
    }

    public function default(): Currency
    {
        return $this->active()->firstWhere('is_default', true) ?? $this->active()->first();
    }

    public function find(?string $code): ?Currency
    {
        if (! $code) {
            return null;
        }

        return $this->active()->firstWhere('code', strtoupper($code));
    }

    public function current(): Currency
    {
        if ($this->current === null) {
            $code = session('currency') ?? request()->cookie('currency');
            $this->current = $this->find($code) ?? $this->default();
        }

        return $this->current;
    }

    /** Convertit un montant exprimé en devise de base (EUR) vers la devise donnée. */
    public function convert(float $amount, Currency $currency, ?float $rate = null): float
    {
        return round($amount * ($rate ?? $currency->rate), $currency->decimals);
    }

    /**
     * Formate un montant de base (EUR) dans la devise courante,
     * ou dans $code avec le taux $rate (ex. commande déjà passée).
     */
    public function format(float $amount, ?string $code = null, ?float $rate = null): string
    {
        if ($code !== null) {
            $code = strtoupper($code);
            $currency = $this->active()->firstWhere('code', $code)
                ?? Currency::where('code', $code)->first()
                ?? new Currency(['code' => $code, 'symbol' => $code, 'decimals' => 2, 'rate' => 1]);
        } else {
            $currency = $this->current();
        }

        $value = $this->convert($amount, $currency, $rate);
        $isFrench = app()->getLocale() === 'fr';

        $number = number_format($value, $currency->decimals, $isFrench ? ',' : '.', $isFrench ? "\u{202F}" : ',');

        if ($isFrench) {
            return $number . "\u{00A0}" . $currency->symbol;
        }

        return $currency->symbol . (preg_match('/[A-Za-z]/', $currency->symbol) ? "\u{00A0}" : '') . $number;
    }
}

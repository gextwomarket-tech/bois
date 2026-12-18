<?php

use App\Services\CurrencyManager;

if (! function_exists('money')) {
    /** Montant (exprimé en EUR) converti et formaté dans la devise du visiteur (ou de la commande). */
    function money(float|int|string|null $amount, ?string $currencyCode = null, float|int|string|null $rate = null): string
    {
        return app(CurrencyManager::class)->format((float) $amount, $currencyCode, $rate !== null ? (float) $rate : null);
    }
}

if (! function_exists('money_base')) {
    /** Montant en devise de base (EUR), sans conversion — utilisé en administration. */
    function money_base(float|int|string|null $amount): string
    {
        return app(CurrencyManager::class)->format((float) $amount, 'EUR', 1.0);
    }
}

if (! function_exists('media_url')) {
    function media_url(string $path): string
    {
        return route('media', ['path' => ltrim($path, '/')]);
    }
}

if (! function_exists('current_currency')) {
    function current_currency(): \App\Models\Currency
    {
        return app(CurrencyManager::class)->current();
    }
}

if (! function_exists('clean_translations')) {
    /** Nettoie translations[lang][champ] : ne garde que les valeurs non vides. */
    function clean_translations(?array $input, array $fields): ?array
    {
        $out = [];
        foreach ((array) $input as $code => $values) {
            if (! is_string($code) || ! preg_match("/^[a-z]{2}$/", $code) || ! is_array($values)) {
                continue;
            }
            foreach ($fields as $field) {
                $value = trim((string) ($values[$field] ?? ""));
                if ($value !== "") {
                    $out[$code][$field] = mb_substr($value, 0, 5000);
                }
            }
        }

        return $out ?: null;
    }
}

if (! function_exists('site')) {
    /** Paramètre du site modifiable depuis l'administration (config/site.php). */
    function site(string $key, ?string $locale = null): mixed
    {
        return app(\App\Services\SiteSettings::class)->get($key, $locale);
    }
}

if (! function_exists('prototype_mode')) {
    /** Les mentions « Prototype / MVP » sont-elles activées depuis l'admin (Paramètres > Affichage) ? Désactivé par défaut. */
    function prototype_mode(): bool
    {
        return filter_var(site('show_prototype'), FILTER_VALIDATE_BOOL);
    }
}

if (! function_exists('site_media')) {
    /** Média d'une zone du site : ['kind' => image|video|embed, 'src' => ...] ou null. */
    function site_media(string $key): ?array
    {
        return app(\App\Services\SiteSettings::class)->media($key);
    }
}

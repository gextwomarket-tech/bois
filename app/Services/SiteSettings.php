<?php

namespace App\Services;

use App\Models\Media;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Throwable;

/** Lecture et écriture des paramètres du site définis dans config/site.php. */
class SiteSettings
{
    private const CACHE_KEY = 'site_settings';

    private ?array $values = null;

    private array $mediaCache = [];

    public function groups(): array
    {
        return config('site.groups', []);
    }

    public function field(string $key): ?array
    {
        foreach ($this->groups() as $group) {
            if (isset($group['fields'][$key])) {
                return $group['fields'][$key];
            }
        }

        return null;
    }

    public function raw(string $key): ?string
    {
        return $this->all()[$key] ?? null;
    }

    public function all(): array
    {
        if ($this->values === null) {
            try {
                $this->values = Cache::rememberForever(self::CACHE_KEY, fn () => SiteSetting::pluck('value', 'key')->all());
            } catch (Throwable) {
                $this->values = [];
            }
        }

        return $this->values;
    }

    /** Valeur d'un paramètre, dans la langue demandée (ou courante) avec repli sur la langue par défaut puis sur la valeur d'origine. */
    public function get(string $key, ?string $locale = null): mixed
    {
        $field = $this->field($key);
        $default = $field['default'] ?? null;
        $raw = $this->raw($key);

        if (($field['translatable'] ?? false) === true) {
            $values = $raw ? (json_decode($raw, true) ?: []) : [];
            $locale ??= app()->getLocale();
            $fallback = app(LocaleManager::class)->default()->code;
            $text = trim((string) ($values[$locale] ?? ''));
            if ($text === '') {
                $text = trim((string) ($values[$fallback] ?? ''));
            }

            return $text !== '' ? $text : ($default ? __($default) : '');
        }

        if ($raw === null || $raw === '') {
            return $default;
        }

        return ($field['type'] ?? 'text') === 'range' ? (int) $raw : $raw;
    }

    /** Toutes les langues saisies d'un paramètre traduisible : [code => texte]. */
    public function translations(string $key): array
    {
        $raw = $this->raw($key);

        return $raw ? (json_decode($raw, true) ?: []) : [];
    }

    /** Média associé à une zone : ['kind' => image|video|embed, 'src' => ..., 'mime' => ..., 'alt' => ...] ou null. */
    public function media(string $key): ?array
    {
        $field = $this->field($key);
        $id = (int) $this->raw($key);

        if ($id > 0) {
            $media = $this->mediaCache[$id] ??= Media::find($id);
            if ($media) {
                $src = match ($media->type) {
                    'embed' => $media->embed_src,
                    default => $media->file_url,
                };
                if ($src) {
                    return ['kind' => $media->type, 'src' => $src, 'mime' => $media->mime, 'alt' => $media->alt ?? ''];
                }
            }
        }

        if (! empty($field['default_path'])) {
            return ['kind' => 'image', 'src' => media_url($field['default_path']), 'mime' => null, 'alt' => ''];
        }

        return null;
    }

    /** Enregistre des valeurs [clé => valeur brute] (les traductions sont déjà encodées en JSON). */
    public function save(array $values): void
    {
        foreach ($values as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget(self::CACHE_KEY);
        $this->values = null;
        $this->mediaCache = [];

        if (! empty($values['name'])) {
            config(['app.name' => $values['name']]);
        }
    }
}

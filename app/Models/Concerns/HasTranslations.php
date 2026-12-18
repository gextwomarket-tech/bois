<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    public function translated(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $value = $this->translations[$locale][$field] ?? null;

        return filled($value) ? $value : $this->{$field};
    }

    public function getLocalizedNameAttribute(): ?string
    {
        return $this->translated('name');
    }

    public function getLocalizedDescriptionAttribute(): ?string
    {
        return $this->translated('description');
    }
}

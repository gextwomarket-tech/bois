<?php

namespace App\Services;

use App\Models\Language;
use Illuminate\Support\Collection;
use Throwable;

class LocaleManager
{
    private ?Collection $active = null;

    public function active(): Collection
    {
        if ($this->active === null) {
            try {
                $this->active = Language::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
            } catch (Throwable) {
                $this->active = collect();
            }

            if ($this->active->isEmpty()) {
                $this->active = collect([new Language([
                    'code' => config('app.locale', 'fr'),
                    'name' => 'Français',
                    'native_name' => 'Français',
                    'is_active' => true,
                    'is_default' => true,
                ])]);
            }
        }

        return $this->active;
    }

    public function default(): Language
    {
        return $this->active()->firstWhere('is_default', true) ?? $this->active()->first();
    }

    public function isActive(?string $code): bool
    {
        return $code !== null && $this->active()->contains('code', $code);
    }
}

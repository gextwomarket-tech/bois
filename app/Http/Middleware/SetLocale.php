<?php

namespace App\Http\Middleware;

use App\Services\LocaleManager;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function __construct(private LocaleManager $locales)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale') ?? $request->cookie('locale');

        if (! $this->locales->isActive($locale)) {
            $locale = $this->locales->default()->code;
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers;

class MediaController extends Controller
{
    private const PLACEHOLDER_SVG = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400"><rect width="400" height="400" fill="#e5e5e2"/><g transform="translate(150,150)" fill="none" stroke="#9aa39c" stroke-width="6"><rect width="100" height="100" rx="8"/><circle cx="30" cy="30" r="12"/><path d="M0 80 L35 45 L60 65 L100 25 L100 100 L0 100 Z" fill="#9aa39c" stroke="none"/></g></svg>';

    public function show(string $path)
    {
        $headers = ['Cache-Control' => 'public, max-age=2592000'];

        if (preg_match('#^[A-Za-z0-9._/-]+$#', $path) && ! str_contains($path, '..')) {
            $candidates = [
                public_path('images/' . $path),
                storage_path('app/public/' . $path),
                public_path('storage/' . $path),
            ];

            foreach ($candidates as $file) {
                if (is_file($file)) {
                    return response()->file($file, $headers);
                }
            }
        }

        return response(self::PLACEHOLDER_SVG, 200, ['Content-Type' => 'image/svg+xml', 'Cache-Control' => 'public, max-age=300']);
    }
}

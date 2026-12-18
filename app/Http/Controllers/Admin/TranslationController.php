<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Language;
use App\Services\LocaleManager;
use App\Services\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

/** Éditeur des fichiers de traduction lang/xx.json, avec sauvegarde avant chaque écriture. */
class TranslationController extends Controller
{
    private const PER_PAGE = 40;

    private const KEEP_BACKUPS = 20;

    public function index(Request $request)
    {
        $languages = Language::orderBy('sort_order')->orderBy('id')->get();
        $default = app(LocaleManager::class)->default()->code;
        $code = $this->resolveCode($request->string('lang', $default)->toString());
        $isDefault = $code === $default;

        $file = $this->read($code);
        $keys = collect(array_keys($file))->merge($this->usedKeys())->unique()->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();

        $q = mb_strtolower($request->string('q')->trim()->toString());
        $filter = $request->string('filter', 'all')->toString();

        $rows = $keys->map(fn (string $key) => [
            'key' => $key,
            'value' => $file[$key] ?? null,
            'used' => in_array($key, $this->usedKeys(), true),
        ])->filter(function (array $row) use ($q, $filter, $isDefault) {
            if ($q !== '' && ! str_contains(mb_strtolower($row['key'].' '.($row['value'] ?? '')), $q)) {
                return false;
            }

            return match ($filter) {
                'missing' => ! $isDefault && $row['value'] === null && $row['used'],
                'custom' => $row['value'] !== null && $row['value'] !== $row['key'],
                'unused' => ! $row['used'],
                default => true,
            };
        })->values();

        $page = max(1, (int) $request->input('page', 1));
        $paginator = new LengthAwarePaginator(
            $rows->forPage($page, self::PER_PAGE)->values(),
            $rows->count(),
            self::PER_PAGE,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.translations.index', [
            'languages' => $languages,
            'code' => $code,
            'isDefault' => $isDefault,
            'rows' => $paginator,
            'q' => $q,
            'filter' => $filter,
            'total' => $keys->count(),
            'missing' => $isDefault ? 0 : $keys->filter(fn ($k) => ! array_key_exists($k, $file) && in_array($k, $this->usedKeys(), true))->count(),
            'backups' => $this->backups($code),
        ]);
    }

    public function update(Request $request, string $code)
    {
        $code = $this->resolveCode($code);
        $default = app(LocaleManager::class)->default()->code;

        $data = $request->validate([
            'rows' => ['required', 'array', 'max:'.self::PER_PAGE],
            'rows.*.key' => ['required', 'string', 'max:500'],
            'rows.*.value' => ['nullable', 'string', 'max:5000'],
        ]);

        $file = $this->read($code);
        $changed = 0;
        foreach ($data['rows'] as $row) {
            $key = $row['key'];
            $value = trim((string) ($row['value'] ?? ''));
            $current = $file[$key] ?? null;

            if ($value === '' || ($code === $default && $value === $key)) {
                if ($current !== null) {
                    unset($file[$key]);
                    $changed++;
                }
            } elseif ($current !== $value) {
                $file[$key] = $value;
                $changed++;
            }
        }

        if ($changed > 0) {
            $this->write($code, $file);
            ActivityLog::log('translations_updated', "Traductions {$code} : {$changed} modification(s)");
        }

        return back()->with('success', $changed > 0 ? "{$changed} traduction(s) enregistrée(s)." : 'Aucune modification.');
    }

    public function store(Request $request, string $code)
    {
        $code = $this->resolveCode($code);
        $data = $request->validate([
            'key' => ['required', 'string', 'max:500'],
            'value' => ['required', 'string', 'max:5000'],
        ]);

        $file = $this->read($code);
        $file[$data['key']] = trim($data['value']);
        $this->write($code, $file);
        ActivityLog::log('translations_updated', "Traductions {$code} : clé ajoutée");

        return back()->with('success', 'Clé ajoutée.');
    }

    public function destroy(Request $request, string $code)
    {
        $code = $this->resolveCode($code);
        $key = $request->validate(['key' => ['required', 'string', 'max:500']])['key'];

        $file = $this->read($code);
        if (array_key_exists($key, $file)) {
            unset($file[$key]);
            $this->write($code, $file);
            ActivityLog::log('translations_updated', "Traductions {$code} : clé supprimée");
        }

        return back()->with('success', 'Clé supprimée : le texte d\'origine sera utilisé.');
    }

    public function restore(Request $request, string $code)
    {
        $code = $this->resolveCode($code);
        $name = $request->validate(['backup' => ['required', 'string']])['backup'];
        abort_unless(in_array($name, array_column($this->backups($code), 'name'), true), 404);

        $content = File::get($this->backupDir().'/'.$name);
        abort_unless(is_array(json_decode($content, true)), 422);

        $this->write($code, json_decode($content, true));
        ActivityLog::log('translations_updated', "Traductions {$code} : sauvegarde {$name} restaurée");

        return back()->with('success', 'Sauvegarde restaurée.');
    }

    private function resolveCode(string $code): string
    {
        abort_unless(preg_match('/^[a-z]{2}$/', $code) && Language::where('code', $code)->exists(), 404);

        return $code;
    }

    private function path(string $code): string
    {
        return lang_path($code.'.json');
    }

    private function read(string $code): array
    {
        $path = $this->path($code);

        return is_file($path) ? (json_decode(File::get($path), true) ?: []) : [];
    }

    private function write(string $code, array $data): void
    {
        $path = $this->path($code);
        File::ensureDirectoryExists($this->backupDir());

        if (is_file($path)) {
            File::copy($path, $this->backupDir().'/'.$code.'-'.now()->format('Ymd-His-u').'.json');
            $old =array_slice(array_column($this->backups($code), 'name'), self::KEEP_BACKUPS);
            foreach ($old as $name) {
                File::delete($this->backupDir().'/'.$name);
            }
        }

        File::put($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n", true);
    }

    private function backupDir(): string
    {
        return storage_path('app/lang-backups');
    }

    /** Sauvegardes de la langue, de la plus récente à la plus ancienne. */
    private function backups(string $code): array
    {
        $files = glob($this->backupDir().'/'.$code.'-*.json') ?: [];
        rsort($files);

        return array_map(fn (string $f) => ['name' => basename($f), 'at' => date('d/m/Y H:i', filemtime($f)), 'size' => filesize($f)], $files);
    }

    /** Textes traduisibles repérés dans les vues, le code et les paramètres du site. */
    private function usedKeys(): array
    {
        return Cache::remember('translation_used_keys', 600, function () {
            $keys = [];
            $files = array_merge(
                File::allFiles(resource_path('views')),
                File::allFiles(app_path()),
            );
            foreach ($files as $file) {
                if (! preg_match('/\.php$/', $file->getFilename())) {
                    continue;
                }
                if (preg_match_all('/(?:__|trans|@lang)\(\s*([\'"])((?:\\\\.|(?!\1).)+?)\1/su', File::get($file->getPathname()), $m)) {
                    foreach ($m[2] as $text) {
                        $keys[] = stripcslashes($text);
                    }
                }
            }
            foreach (app(SiteSettings::class)->groups() as $group) {
                foreach ($group['fields'] as $field) {
                    if (($field['translatable'] ?? false) && ! empty($field['default'])) {
                        $keys[] = $field['default'];
                    }
                }
            }

            return array_values(array_unique(array_filter($keys, fn ($k) => mb_strlen($k) > 1)));
        });
    }
}

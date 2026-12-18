<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use App\Services\LocaleManager;
use App\Services\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiteSettingController extends Controller
{
    public function edit(SiteSettings $settings, string $group = 'identity')
    {
        abort_unless(isset($settings->groups()[$group]), 404);

        return view('admin.site.edit', [
            'settings' => $settings,
            'groups' => $settings->groups(),
            'current' => $group,
            'languages' => app(LocaleManager::class)->active(),
        ]);
    }

    public function update(Request $request, SiteSettings $settings, string $group)
    {
        $definition = $settings->groups()[$group] ?? abort(404);
        $codes = app(LocaleManager::class)->active()->pluck('code')->all();

        $rules = [];
        foreach ($definition['fields'] as $key => $field) {
            $max = $field['max'] ?? 255;
            $base = match ($field['type']) {
                'email' => ['nullable', 'email', "max:$max"],
                'url' => ['nullable', 'url', "max:$max"],
                'media' => ['nullable', 'integer', Rule::exists('media', 'id')],
                'toggle' => ['nullable', 'in:0,1'],
                'range' => ['nullable', 'integer', 'min:'.($field['min'] ?? 0), 'max:'.($field['max'] ?? 100)],
                default => ['nullable', 'string', "max:$max"],
            };
            if ($field['translatable'] ?? false) {
                $rules["s.$key"] = ['nullable', 'array'];
                $rules["s.$key.*"] = ['nullable', 'string', "max:$max"];
            } else {
                $rules["s.$key"] = $base;
            }
        }
        $input = $request->validate($rules)['s'] ?? [];

        $values = [];
        foreach ($definition['fields'] as $key => $field) {
            $value = $input[$key] ?? null;

            if ($field['translatable'] ?? false) {
                $clean = [];
                foreach ($codes as $code) {
                    $text = trim((string) ($value[$code] ?? ''));
                    if ($text !== '') {
                        $clean[$code] = $text;
                    }
                }
                $values[$key] = $clean ? json_encode($clean, JSON_UNESCAPED_UNICODE) : null;
            } elseif ($field['type'] === 'media' && $value) {
                $media = Media::find($value);
                if ($media && ($field['media'] ?? 'image') === 'image' && $media->type !== 'image') {
                    return back()->withErrors(["s.$key" => 'Cette zone n\'accepte qu\'une image.'])->withInput();
                }
                $values[$key] = (string) $value;
            } else {
                $values[$key] = ($value === null || $value === '') ? null : trim((string) $value);
            }
        }

        $settings->save($values);
        ActivityLog::log('site_settings_updated', "Paramètres du site modifiés : {$definition['label']}");

        return redirect()->route('admin.site.edit', $group)->with('success', 'Paramètres enregistrés.');
    }
}

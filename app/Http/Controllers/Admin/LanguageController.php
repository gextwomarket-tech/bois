<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index()
    {
        return view('admin.languages.index', ['languages' => Language::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'alpha', 'size:2', 'unique:languages,code'],
            'name' => ['required', 'string', 'max:60'],
            'native_name' => ['required', 'string', 'max:60'],
        ]);
        $data['code'] = strtolower($data['code']);
        $language = Language::create($data + ['is_active' => true, 'sort_order' => (int) Language::max('sort_order') + 1]);
        ActivityLog::log('language_created', "Langue ajoutée : {$language->code}");

        return back()->with('success', "Langue ajoutée. Ajoutez le fichier lang/{$language->code}.json pour traduire l'interface.");
    }

    public function update(Request $request, Language $language)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'native_name' => ['required', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $active = $request->boolean('is_active') || $language->is_default;
        $language->update([
            'name' => $data['name'],
            'native_name' => $data['native_name'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $active,
        ]);

        if ($request->boolean('is_default')) {
            Language::where('id', '!=', $language->id)->update(['is_default' => false]);
            $language->update(['is_default' => true, 'is_active' => true]);
        }
        ActivityLog::log('language_updated', "Langue modifiée : {$language->code}");

        return back()->with('success', 'Langue mise à jour.');
    }

    public function destroy(Language $language)
    {
        if ($language->is_default) {
            return back()->withErrors(['language' => 'Impossible de supprimer la langue par défaut.']);
        }
        $language->delete();
        ActivityLog::log('language_deleted', "Langue supprimée : {$language->code}");

        return back()->with('success', 'Langue supprimée.');
    }
}

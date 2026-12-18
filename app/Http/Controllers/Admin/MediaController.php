<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use App\Models\SiteSetting;
use App\Services\SiteSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->string('type')->toString();
        $media = Media::query()
            ->when(in_array($type, ['image', 'video', 'embed'], true), fn ($q) => $q->where('type', $type))
            ->latest('id')
            ->paginate(24)
            ->withQueryString();

        return view('admin.media.index', ['media' => $media, 'type' => $type, 'usage' => $this->usage()]);
    }

    /** Liste JSON pour le sélecteur de médias (fenêtre des formulaires). */
    public function list(Request $request): JsonResponse
    {
        $kind = $request->string('kind', 'image')->toString();

        $items = Media::query()
            ->when($kind === 'image', fn ($q) => $q->where('type', 'image'))
            ->latest('id')
            ->limit(80)
            ->get()
            ->map(fn (Media $m) => [
                'id' => $m->id,
                'type' => $m->type,
                'title' => $m->title ?: ($m->type === 'embed' ? $m->url : basename((string) $m->path)),
                'thumb' => $m->type === 'image' ? $m->file_url : null,
            ]);

        return response()->json($items);
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array', 'max:10'],
            'files.*' => [
                'file',
                function (string $attribute, mixed $file, \Closure $fail) {
                    $mime = $file->getMimeType();
                    $isImage = in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true);
                    $isVideo = in_array($mime, ['video/mp4', 'video/webm'], true);
                    if (! $isImage && ! $isVideo) {
                        $fail('Formats acceptés : JPG, PNG, WEBP, GIF, MP4, WEBM.');
                    } elseif ($isImage && $file->getSize() > 5 * 1024 * 1024) {
                        $fail('Une image ne doit pas dépasser 5 Mo.');
                    } elseif ($isVideo && $file->getSize() > 40 * 1024 * 1024) {
                        $fail('Une vidéo ne doit pas dépasser 40 Mo. Pour une vidéo plus lourde, utilisez un lien YouTube ou Vimeo.');
                    }
                },
            ],
        ]);

        $created = [];
        foreach ($request->file('files') as $file) {
            $mime = $file->getMimeType();
            $path = $file->store('media', 'public');
            $created[] = Media::create([
                'type' => str_starts_with($mime, 'video/') ? 'video' : 'image',
                'path' => $path,
                'title' => Str::limit(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), 120, ''),
                'mime' => $mime,
                'size' => $file->getSize(),
            ]);
        }

        ActivityLog::log('media_uploaded', count($created).' média(s) ajouté(s) à la médiathèque');

        if ($request->expectsJson()) {
            return response()->json(['count' => count($created), 'ids' => collect($created)->pluck('id')]);
        }

        return back()->with('success', count($created).' média(s) ajouté(s).');
    }

    public function storeEmbed(Request $request)
    {
        $data = $request->validate([
            'url' => ['required', 'url', 'max:500', 'regex:~(youtube\.com|youtu\.be|vimeo\.com)~i'],
            'title' => ['nullable', 'string', 'max:160'],
        ], ['url.regex' => 'Seuls les liens YouTube et Vimeo sont acceptés.']);

        $media = new Media(['type' => 'embed', 'url' => $data['url'], 'title' => ($data['title'] ?? null) ?: 'Vidéo en ligne']);
        if (! $media->embed_src) {
            return back()->withErrors(['url' => "Impossible de reconnaître l'identifiant de cette vidéo."])->withInput();
        }
        $media->save();

        ActivityLog::log('media_uploaded', "Vidéo en ligne ajoutée : {$media->url}");

        return back()->with('success', 'Vidéo ajoutée à la médiathèque.');
    }

    public function update(Request $request, Media $media)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:160'],
            'alt' => ['nullable', 'string', 'max:255'],
        ]);
        $media->update($data);

        return back()->with('success', 'Média mis à jour.');
    }

    public function destroy(Media $media)
    {
        if (isset($this->usage()[$media->id])) {
            return back()->withErrors(['media' => 'Ce média est utilisé dans : '.implode(', ', $this->usage()[$media->id]).'. Remplacez-le d\'abord.']);
        }

        $media->delete();
        ActivityLog::log('media_deleted', "Média supprimé : #{$media->id}");

        return back()->with('success', 'Média supprimé.');
    }

    /** Zones du site qui utilisent un média : [id média => [libellés]]. */
    private function usage(): array
    {
        $settings = app(SiteSettings::class);
        $mediaFields = [];
        foreach ($settings->groups() as $group) {
            foreach ($group['fields'] as $key => $field) {
                if (($field['type'] ?? '') === 'media') {
                    $mediaFields[$key] = $field['label'];
                }
            }
        }

        $usage = [];
        foreach (SiteSetting::whereIn('key', array_keys($mediaFields))->get() as $row) {
            if ((int) $row->value > 0) {
                $usage[(int) $row->value][] = $mediaFields[$row->key];
            }
        }

        return $usage;
    }
}

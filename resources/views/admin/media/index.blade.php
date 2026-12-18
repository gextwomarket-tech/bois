<x-admin-layout>
    <x-slot name="title">Médiathèque</x-slot>

    @php($input = 'field !py-2.5 !text-sm')

    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Médiathèque</span>
            <p class="text-sm text-on-surface-variant">Images et vidéos réutilisables dans les zones du site (<a class="underline underline-offset-4" href="{{ route('admin.site.edit', 'sections') }}">Paramètres &gt; Accueil et médias</a>).</p>
        </div>

        @if($errors->any())
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold">{{ $errors->first() }}</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
            <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="card p-5 flex flex-col gap-3">
                @csrf
                <h2 class="font-semibold">Envoyer des fichiers</h2>
                <input type="file" name="files[]" multiple required accept="image/png,image/jpeg,image/webp,image/gif,video/mp4,video/webm" class="{{ $input }} file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-primary-container file:text-on-primary-container">
                <p class="text-xs text-on-surface-variant">Images JPG, PNG, WEBP, GIF (5 Mo max) ; vidéos MP4 ou WEBM (40 Mo max, courtes et silencieuses de préférence).</p>
                <button class="btn-primary btn-sm self-start">Envoyer</button>
            </form>

            <form action="{{ route('admin.media.embed') }}" method="POST" class="card p-5 flex flex-col gap-3">
                @csrf
                <h2 class="font-semibold">Ajouter une vidéo YouTube ou Vimeo</h2>
                <input type="url" name="url" value="{{ old('url') }}" required placeholder="https://www.youtube.com/watch?v=…" class="{{ $input }}">
                <input name="title" value="{{ old('title') }}" maxlength="160" placeholder="Titre (facultatif)" class="{{ $input }}">
                <button class="btn-dark btn-sm self-start">Ajouter le lien</button>
            </form>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach([''=>'Tous', 'image'=>'Images', 'video'=>'Vidéos', 'embed'=>'Liens en ligne'] as $k => $l)
                <a href="{{ route('admin.media.index', $k ? ['type' => $k] : []) }}" class="chip {{ $type === $k ? 'chip-active' : '' }}">{{ $l }}</a>
            @endforeach
        </div>

        @if($media->isEmpty())
            <div class="bg-white border border-outline-variant/70 rounded-2xl p-12 text-center text-on-surface-variant">Aucun média pour le moment.</div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach($media as $m)
                    <div class="card overflow-hidden flex flex-col">
                        <div class="aspect-[16/9] bg-surface-container flex items-center justify-center">
                            @if($m->type === 'image')
                                <img src="{{ $m->file_url }}" alt="{{ $m->alt }}" loading="lazy" class="h-full w-full object-cover">
                            @elseif($m->type === 'video')
                                <video src="{{ $m->file_url }}" class="h-full w-full object-cover" muted preload="metadata" controls></video>
                            @else
                                <span aria-hidden="true" class="material-symbols-outlined text-[48px] text-on-surface-variant">smart_display</span>
                            @endif
                        </div>
                        <form action="{{ route('admin.media.update', $m) }}" method="POST" class="p-space-sm flex flex-col gap-2">
                            @csrf @method('PUT')
                            <input name="title" value="{{ $m->title }}" maxlength="160" class="{{ $input }}" aria-label="Titre" placeholder="Titre">
                            @if($m->type === 'image')<input name="alt" value="{{ $m->alt }}" maxlength="255" class="{{ $input }}" aria-label="Texte alternatif" placeholder="Texte alternatif (accessibilité)">@endif
                            @php($meta = array_filter([strtoupper($m->type), $m->size ? number_format($m->size / 1024 / 1024, 2, ',', ' ').' Mo' : null, $m->url]))
                            <p class="text-xs text-on-surface-variant truncate">{{ implode(' · ', $meta) }}</p>
                            @isset($usage[$m->id])<p class="text-xs font-semibold text-ember">Utilisé : {{ implode(', ', $usage[$m->id]) }}</p>@endisset
                            <div class="flex gap-2">
                                <button class="btn-primary btn-sm">Enregistrer</button>
                                <button type="submit" form="del-media-{{ $m->id }}" class="btn-outline btn-sm hover:!text-error hover:!border-error" onclick="return confirm('Supprimer ce média ?')">Supprimer</button>
                            </div>
                        </form>
                        <form id="del-media-{{ $m->id }}" action="{{ route('admin.media.destroy', $m) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
                    </div>
                @endforeach
            </div>
            <div>{{ $media->links() }}</div>
        @endif
    </div>
</x-admin-layout>

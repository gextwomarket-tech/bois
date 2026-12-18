@props(['media', 'alt' => '', 'fetchpriority' => null])

{{-- Fond de zone : image, vidéo MP4/WEBM (silencieuse, en boucle) ou vidéo YouTube/Vimeo, en "cover". --}}
@if($media)
    @if($media['kind'] === 'video')
        <video src="{{ $media['src'] }}" autoplay muted loop playsinline preload="metadata" aria-hidden="true" {{ $attributes->merge(['class' => 'absolute inset-0 w-full h-full object-cover']) }}></video>
    @elseif($media['kind'] === 'embed')
        <div aria-hidden="true" {{ $attributes->merge(['class' => 'absolute inset-0 overflow-hidden pointer-events-none']) }} style="container-type: size;">
            <iframe src="{{ $media['src'] }}" title="" tabindex="-1" loading="lazy" allow="autoplay; encrypted-media" referrerpolicy="strict-origin-when-cross-origin"
                style="position:absolute;left:50%;top:50%;border:0;width:max(100cqw,177.78cqh);height:max(100cqh,56.25cqw);transform:translate(-50%,-50%);"></iframe>
        </div>
    @else
        <img src="{{ $media['src'] }}" alt="{{ $alt ?: $media['alt'] }}" @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif {{ $attributes->merge(['class' => 'absolute inset-0 w-full h-full object-cover']) }}>
    @endif
@endif

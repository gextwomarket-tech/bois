<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['type', 'path', 'url', 'title', 'alt', 'mime', 'size'];

    protected static function booted(): void
    {
        static::deleted(function (Media $media) {
            if ($media->path && Str::startsWith($media->path, 'media/')) {
                Storage::disk('public')->delete($media->path);
            }
        });
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->path ? media_url($this->path) : null;
    }

    /** Adresse d'intégration d'une vidéo YouTube ou Vimeo : fond silencieux, en boucle. */
    public function getEmbedSrcAttribute(): ?string
    {
        if ($this->type !== 'embed' || ! $this->url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $this->url, $m)) {
            return "https://www.youtube-nocookie.com/embed/{$m[1]}?autoplay=1&mute=1&loop=1&playlist={$m[1]}&controls=0&modestbranding=1&playsinline=1";
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $this->url, $m)) {
            return "https://player.vimeo.com/video/{$m[1]}?background=1&autoplay=1&loop=1&muted=1";
        }

        return null;
    }
}

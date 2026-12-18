<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'description',
        'translations',
        'image',
    ];

    protected function casts(): array
    {
        return ['translations' => 'array'];
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return media_url('placeholder-product.svg');
        }

        return Str::startsWith($this->image, ['http://', 'https://']) ? $this->image : media_url($this->image);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}

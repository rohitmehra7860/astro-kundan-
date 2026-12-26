<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Fillable(['title', 'slug', 'content', 'status', 'author_id', 'category_id', 'featured_image_id', 'featured_image_alt_text', 'is_featured', 'is_pinned'])]
class Post extends Model implements HasMedia
{
    use SoftDeletes, LogsActivity, InteractsWithMedia;

    protected function casts(): array
    {
        return [
            'created_at'  => 'datetime',
            'updated_at'  => 'datetime',
            'is_featured' => 'boolean',
            'is_pinned'   => 'boolean',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function featuredImage()
    {
        return $this->belongsTo(MediaUpload::class, 'featured_image_id');
    }

    public static function fallbackImagePathFor(?string $slug): ?string
    {
        return [
            'what-to-expect-astrology-consultation' => 'images/blog-assets/consultation-expectations.jpg',
            'kundli-matching-compatibility-conversation' => 'images/blog-assets/kundli-compatibility.jpg',
            'thoughtful-relationship-choices' => 'images/blog-assets/relationship-reflection.jpg',
            'ex-love-back-astrology-guide' => 'images/blog-assets/relationship-reflection.jpg',
        ][$slug] ?? null;
    }

    public function hasAvailableFeaturedImage(): bool
    {
        $media = $this->featuredImage?->getFirstMedia('gallery');

        return $media !== null
            && Storage::disk($media->disk)->exists($media->getPathRelativeToRoot());
    }

    public function displayImageUrl(string $conversion = ''): ?string
    {
        if ($this->hasAvailableFeaturedImage()) {
            return $this->featuredImage?->getFirstMediaUrl('gallery', $conversion) ?: null;
        }

        $path = static::fallbackImagePathFor($this->slug);

        return $path && is_file(public_path($path)) ? asset($path) : null;
    }

    public function displayImageAlt(): string
    {
        return trim((string) $this->featured_image_alt_text)
            ?: ($this->hasAvailableFeaturedImage() ? trim((string) $this->featuredImage?->alt_text) : '')
            ?: 'Illustration for '.$this->title;
    }

    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function seoMetadata(): \Illuminate\Database\Eloquent\Relations\MorphOne
    {
        return $this->morphOne(SeoMetadata::class, 'seoable');
    }

    /** Comments on this post */
    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PostComment::class);
    }

    /** Scope: featured posts */
    public function scopeFeatured(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('is_featured', true);
    }

    /** Scope: pinned posts */
    public function scopePinned(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('is_pinned', true);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->sharpen(10);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "Post {$eventName}");
    }
}

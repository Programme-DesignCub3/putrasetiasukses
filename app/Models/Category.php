<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;

abstract class Category extends Model implements HasMedia, Sortable
{
    use HasFactory;
    use HasSlug;
    use HasTranslations;
    use InteractsWithMedia;
    use SortableTrait;

    public const ImageCollection = 'category_image';

    public const GalleryCollection = 'category_gallery';

    /**
     * @var list<string>
     */
    public array $translatable = [
        'name',
        'description',
    ];

    /**
     * @var array<string, mixed>
     */
    public array $sortable = [
        'order_column_name' => 'order_column',
        'sort_when_creating' => true,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'slug',
        'is_active',
        'order_column',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order_column' => 'integer',
        ];
    }

    public function buildSortQuery(): Builder
    {
        return static::query();
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(fn (Category $category): string => $category->getTranslation('name', 'id', false) ?: '')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::ImageCollection)
            ->useDisk('public')
            ->singleFile();

        $this->addMediaCollection(self::GalleryCollection)
            ->useDisk('public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Crop, 400, 400)
            ->format('webp')
            ->quality(82)
            ->optimize()
            ->nonQueued()
            ->performOnCollections(self::ImageCollection, self::GalleryCollection);

        $this->addMediaConversion('web')
            ->fit(Fit::Max, 1200, 1200)
            ->format('webp')
            ->quality(82)
            ->optimize()
            ->nonQueued()
            ->performOnCollections(self::ImageCollection, self::GalleryCollection);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getFirstMediaUrl(self::ImageCollection, 'thumb')
            ?: $this->getFirstMediaUrl(self::ImageCollection, 'web')
            ?: $this->getFirstMediaUrl(self::ImageCollection)
            ?: asset('assets/placeholder-image.svg');
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function getGalleryImagesAttribute(): array
    {
        return $this->getMedia(self::GalleryCollection)
            ->map(fn (Media $media): array => [
                'url' => $media->getUrl('web') ?: $media->getUrl(),
                'thumb' => $media->getUrl('thumb') ?: $media->getUrl(),
                'alt' => $media->name,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public static function translations(string $value): array
    {
        return [
            'id' => $value,
            'en' => $value,
            'zh' => $value,
        ];
    }
}

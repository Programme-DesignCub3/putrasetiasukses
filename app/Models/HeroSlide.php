<?php

namespace App\Models;

use App\Traits\WithLocaleImages;
use Database\Factories\HeroSlideFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class HeroSlide extends Model implements HasMedia, Sortable
{
    /** @use HasFactory<HeroSlideFactory> */
    use HasFactory;

    use HasTranslations;
    use InteractsWithMedia;
    use SortableTrait;
    use WithLocaleImages;

    public const ImageCollection = 'hero_image';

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
    public array $translatable = [
        'label',
        'title',
        'subtitle',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'label',
        'title',
        'subtitle',
        'link',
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

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::ImageCollection)
            ->useDisk('public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('web')
            ->fit(Fit::Max, 1920, 1080)
            ->format('webp')
            ->quality(82)
            ->optimize()
            ->nonQueued()
            ->performOnCollections(self::ImageCollection);
    }

    public function getImageAttribute(): string
    {
        return $this->getLocaleImageUrl(self::ImageCollection, 'web');
    }
}

<?php

namespace App\Models;

use App\Support\FallbackSpatieFileAttachmentProvider;
use Database\Factories\ProductFactory;
use Filament\Forms\Components\RichEditor\Models\Concerns\InteractsWithRichContent;
use Filament\Forms\Components\RichEditor\Models\Contracts\HasRichContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;

class Product extends Model implements HasMedia, HasRichContent, Sortable
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    use HasSlug;
    use HasTranslations;
    use InteractsWithMedia;
    use InteractsWithRichContent;
    use SortableTrait;

    public const MainImageCollection = 'main_image';

    public const GalleryCollection = 'gallery';

    public const BodyAttachmentCollection = 'product_body_attachments';

    /**
     * @var list<string>
     */
    public array $translatable = [
        'category',
        'name',
        'description',
        'content',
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
        'category',
        'name',
        'slug',
        'description',
        'content',
        'is_published',
        'order_column',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'order_column' => 'integer',
        ];
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(fn (Product $product): string => $product->getTranslation('name', 'id', false) ?: '')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    /**
     * @return BelongsToMany<ProductCategory, $this>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(ProductCategory::class, 'product_product_category', 'product_id', 'product_category_id')
            ->orderBy('order_column');
    }

    public function getCategoryNamesAttribute(): string
    {
        if ($this->relationLoaded('categories') && $this->categories->isNotEmpty()) {
            return $this->categories
                ->pluck('name')
                ->filter()
                ->implode(', ');
        }

        return (string) $this->category;
    }

    protected function setUpRichContent(): void
    {
        $this->registerRichContent('content')
            ->fileAttachmentsDisk('public')
            ->fileAttachmentProvider(
                FallbackSpatieFileAttachmentProvider::make()
                    ->collection(self::BodyAttachmentCollection),
            );
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::MainImageCollection)
            ->useDisk('public')
            ->singleFile();

        $this->addMediaCollection(self::GalleryCollection)
            ->useDisk('public');

        $this->addMediaCollection(self::BodyAttachmentCollection)
            ->useDisk('public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Crop, 600, 450)
            ->format('webp')
            ->quality(82)
            ->optimize()
            ->nonQueued()
            ->performOnCollections(self::MainImageCollection, self::GalleryCollection);

        $this->addMediaConversion('web')
            ->fit(Fit::Max, 1600, 1600)
            ->format('webp')
            ->quality(82)
            ->optimize()
            ->nonQueued()
            ->performOnCollections(self::MainImageCollection, self::GalleryCollection);
    }

    public function getMainImageUrlAttribute(): string
    {
        return $this->getFirstMediaUrl(self::MainImageCollection, 'web')
            ?: $this->getFirstMediaUrl(self::MainImageCollection)
            ?: asset('assets/placeholder-image.svg');
    }

    public function getMainThumbUrlAttribute(): string
    {
        return $this->getFirstMediaUrl(self::MainImageCollection, 'thumb')
            ?: $this->getFirstMediaUrl(self::MainImageCollection, 'web')
            ?: $this->getFirstMediaUrl(self::MainImageCollection)
            ?: asset('assets/placeholder-image.svg');
    }

    public function getMainImageSrcsetAttribute(): ?string
    {
        $thumb = $this->main_thumb_url;
        $web = $this->main_image_url;

        return $thumb !== $web ? "{$thumb} 600w, {$web} 1600w" : null;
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
}

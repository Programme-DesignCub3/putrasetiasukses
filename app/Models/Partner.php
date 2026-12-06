<?php

namespace App\Models;

use Database\Factories\PartnerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Partner extends Model implements HasMedia, Sortable
{
    /** @use HasFactory<PartnerFactory> */
    use HasFactory;

    use InteractsWithMedia;
    use SortableTrait;

    public const LogoCollection = 'logo';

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
        $this->addMediaCollection(self::LogoCollection)
            ->useDisk('public')
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('web')
            ->fit(Fit::Max, 400, 400)
            ->format('webp')
            ->quality(82)
            ->optimize()
            ->nonQueued()
            ->performOnCollections(self::LogoCollection);
    }

    public function getLogoAttribute(): string
    {
        return $this->getFirstMediaUrl(self::LogoCollection, 'web')
            ?: $this->getFirstMediaUrl(self::LogoCollection)
            ?: asset('assets/placeholder-image.svg');
    }
}

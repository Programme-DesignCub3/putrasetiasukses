<?php

namespace App\Traits;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

trait WithLocaleImages
{
    public function getLocaleImageUrl(string $collectionName, string $conversion = '', string $fallback = ''): string
    {
        $locale = app()->getLocale();
        $fallback = $fallback !== '' ? $fallback : asset('assets/placeholder-image.svg');

        $media = $this->getMedia($collectionName);

        $localeMedia = $media->first(fn (Media $media): bool => $media->getCustomProperty('locale') === $locale)
            ?? $media->first(fn (Media $media): bool => $media->getCustomProperty('locale') === 'id')
            ?? $media->first();

        if (! $localeMedia) {
            return $fallback;
        }

        $url = $conversion !== '' ? $localeMedia->getUrl($conversion) : $localeMedia->getUrl();

        return $url ?: $localeMedia->getUrl() ?: $fallback;
    }

    public function getLocaleGalleryImages(string $collectionName, string $conversion = ''): array
    {
        $locale = app()->getLocale();
        $media = $this->getMedia($collectionName);

        if ($media->isEmpty()) {
            return [];
        }

        $localeMedia = $media->filter(fn (Media $media): bool => $media->getCustomProperty('locale') === $locale);

        if ($localeMedia->isEmpty()) {
            $localeMedia = $media->filter(fn (Media $media): bool => $media->getCustomProperty('locale') === 'id');
        }

        if ($localeMedia->isEmpty()) {
            $localeMedia = $media;
        }

        return $localeMedia
            ->map(fn (Media $media): array => [
                'url' => ($conversion !== '' ? $media->getUrl($conversion) : $media->getUrl()) ?: $media->getUrl(),
                'thumb' => $media->getUrl('thumb') ?: $media->getUrl(),
                'alt' => $media->name,
            ])
            ->values()
            ->all();
    }
}

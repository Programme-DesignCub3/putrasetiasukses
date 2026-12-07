<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Partner;
use App\Models\ProductCategory;
use App\Support\SeoMetadataBuilder;
use Illuminate\Contracts\View\View;
use Inerba\DbConfig\DbConfig;

class HomeController extends Controller
{
    public function __invoke(SeoMetadataBuilder $metadata): View
    {
        $metadata->build(
            title: __('seo.home.title'),
            description: __('seo.home.description'),
        );

        return view('home', [
            'advantages' => $this->advantages(),
            'productCategories' => ProductCategory::query()
                ->with('media')
                ->orderBy('order_column')
                ->get(),
            'partners' => Partner::query()
                ->where('is_active', true)
                ->ordered()
                ->get(),
            'latestArticle' => Article::query()
                ->where('is_published', true)
                ->latest()
                ->limit(8)
                ->get(),
            'aboutPage' => DbConfig::getGroup('about-page') ?? [
                'gallery_images' => [],
                'youtube_url' => null,
            ],
        ]);
    }

    /**
     * @return array<int, array{title: string, copy: string, icon: string}>
     */
    private function advantages(): array
    {
        $icons = ['star', 'tag', 'shield-check', 'headset', 'truck'];

        return array_map(fn (array $item, string $icon): array => [
            'title' => $item['title'],
            'copy' => $item['copy'],
            'icon' => $icon,
        ], __('home.advantages'), $icons);
    }
}

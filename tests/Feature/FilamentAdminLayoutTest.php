<?php

use App\Filament\Pages\AboutPageSettings;
use App\Filament\Pages\WebsiteSettings;
use App\Filament\Resources\ArticleCategories\Pages\CreateArticleCategory;
use App\Filament\Resources\ArticleCategories\Pages\EditArticleCategory;
use App\Filament\Resources\ArticleCategories\Pages\ListArticleCategories;
use App\Filament\Resources\ArticleCategories\RelationManagers\ArticlesRelationManager;
use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Filament\Resources\ContactMessages\Pages\ViewContactMessage;
use App\Filament\Resources\HeroSlides\Pages\CreateHeroSlide;
use App\Filament\Resources\Partners\Pages\CreatePartner;
use App\Filament\Resources\ProductCategories\Pages\CreateProductCategory;
use App\Filament\Resources\ProductCategories\Pages\ListProductCategories;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\ProjectCategories\Pages\CreateProjectCategory;
use App\Filament\Resources\ProjectCategories\Pages\ListProjectCategories;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\Testimonials\Pages\CreateTestimonial;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\User;
use Benriadh1\FilamentTranslationManager\Pages\TranslationManagerEnhancedPage;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Prunacatalin\FilamentLocaleSwitcher\LocaleSwitchPlugin;

uses(RefreshDatabase::class);

test('filament resource list pages render with the admin layout', function (string $page): void {
    $this->actingAs(User::factory()->create());

    Livewire::test($page)
        ->assertStatus(200);
})->with([
    ListArticleCategories::class,
    ListArticles::class,
    ListContactMessages::class,
    ListProductCategories::class,
    ListProducts::class,
    ListProjectCategories::class,
    ListProjects::class,
    TranslationManagerEnhancedPage::class,
]);

test('filament settings pages render the form layout', function (string $page): void {
    $this->actingAs(User::factory()->create());

    Livewire::test($page)
        ->assertSuccessful();
})->with([
    [WebsiteSettings::class],
    [AboutPageSettings::class],
]);

test('filament contact message view renders and escapes the message body', function (): void {
    $this->actingAs(User::factory()->create());

    $message = ContactMessage::factory()->create([
        'message' => '<script>alert(1)</script>'.PHP_EOL.'Baris kedua.',
    ]);

    Livewire::test(ViewContactMessage::class, ['record' => $message->id])
        ->assertSuccessful()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
});

test('filament create pages render the form layout', function (string $page): void {
    $this->actingAs(User::factory()->create());

    Livewire::test($page)
        ->assertSuccessful();
})->with([
    CreateArticleCategory::class,
    CreateArticle::class,
    CreateProductCategory::class,
    CreateProduct::class,
    CreateProjectCategory::class,
    CreateProject::class,
    CreateHeroSlide::class,
    CreatePartner::class,
    CreateTestimonial::class,
]);

test('category relation manager rows link to the related record', function (): void {
    $this->actingAs(User::factory()->create());

    $article = Article::factory()->create();
    $category = $article->categories()->firstOrFail();

    Livewire::test(ArticlesRelationManager::class, [
        'ownerRecord' => $category,
        'pageClass' => EditArticleCategory::class,
    ])
        ->assertCanSeeTableRecords([$article])
        ->assertSeeHtml('href="'.ArticleResource::getUrl('edit', ['record' => $article]).'"');
});

test('filament admin panel registers the language switcher', function (): void {
    $plugin = Filament::getPanel('admin')->getPlugin('webdirect-locale-switcher');

    expect($plugin)->toBeInstanceOf(LocaleSwitchPlugin::class)
        ->and($plugin->getLocales())->toBe(['id', 'en', 'zh']);
});

<?php

use App\Livewire\ContactForm;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Partner;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Support\Sitemap\SitemapBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Inerba\DbConfig\DbConfig;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    RateLimiter::clear('contact-form:127.0.0.1');
});

test('home page renders with shared site content', function () {
    $this->withHeaders(['Accept-Language' => 'id'])->get('/')
        ->assertSuccessful()
        ->assertSee('PT Putra Setia Sukses Bersama')
        ->assertSee('Katalog Produk')
        ->assertSee('Mengapa Pelanggan Memilih')
        ->assertSee('Minta<br>Penawaran', false);
});

test('home gallery renders settings images', function () {
    Storage::fake('public');

    UploadedFile::fake()->image('warehouse.jpg')
        ->storeAs('about/gallery', 'warehouse.jpg', 'public');

    DbConfig::set('about-page.gallery_images', ['about/gallery/warehouse.jpg']);

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/')
        ->assertSuccessful()
        ->assertSee('/storage/about/gallery/warehouse.jpg', false);
});

test('home page partners render in the logo cloud', function () {
    Partner::factory()->create([
        'name' => 'PT Mitra Sukses',
    ]);

    $this->withHeaders(['Accept-Language' => 'id'])->get('/')
        ->assertSuccessful()
        ->assertSee('Partner Kami')
        ->assertSee('alt="PT Mitra Sukses"', false);
});

test('home page advantages show translated content', function () {
    $this->withHeaders(['Accept-Language' => 'id'])->get('/')
        ->assertSuccessful()
        ->assertSee(__('home.advantages.0.title', locale: 'id'))
        ->assertDontSee(__('home.advantages.0.title', locale: 'en'));

    $this->withHeaders(['Accept-Language' => 'en'])->get('/en')
        ->assertSuccessful()
        ->assertSee(__('home.advantages.0.title', locale: 'en'))
        ->assertDontSee(__('home.advantages.0.title', locale: 'id'));
});

test('about page renders hardcoded copy with settings media', function () {
    Storage::fake('public');

    UploadedFile::fake()->image('warehouse.jpg')
        ->storeAs('about/gallery', 'warehouse.jpg', 'public');

    DbConfig::set('about-page.gallery_images', ['about/gallery/warehouse.jpg']);
    DbConfig::set('about-page.youtube_url', 'https://www.youtube.com/embed/test-video');

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/about')
        ->assertSuccessful()
        ->assertSee('Tentang Kami')
        ->assertSee('Visi')
        ->assertSee('Misi')
        ->assertSee('test-video');
});

test('product page renders managed content', function () {
    $product = Product::factory()->create();

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/products')
        ->assertSuccessful()
        ->assertSee('Produk')
        ->assertSee($product->getTranslation('name', 'id'))
        ->assertSee(route('products.show', $product), false);

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/products/'.$product->slug)
        ->assertSuccessful()
        ->assertSee($product->getTranslation('name', 'id'))
        ->assertSee('Deskripsi Barang')
        ->assertSee('Pesan & Hubungi')
        ->assertSee('gallery-main');
});

test('article pages render managed content', function () {
    $article = Article::factory()->create();
    $richArticle = Article::factory()->create([
        'title' => [
            'id' => 'Artikel Rich Text',
            'en' => '',
            'zh' => '',
        ],
        'slug' => 'artikel-rich-text',
        'body' => [
            'id' => '<h2>Subjudul Rich Text</h2><p><strong>Isi artikel tebal</strong></p>',
            'en' => '',
            'zh' => '',
        ],
    ]);

    $this->followingRedirects()->withHeaders(['Accept-Language' => 'id'])->get('/id/articles')
        ->assertSuccessful()
        ->assertSee('Artikel Terbaru')
        ->assertSee($article->getTranslation('title', 'id'));

    $this->followingRedirects()->withHeaders(['Accept-Language' => 'id'])->get('/id/articles/'.$article->slug)
        ->assertSuccessful()
        ->assertSee($article->author)
        ->assertSee($article->getTranslation('title', 'id'));

    $this->followingRedirects()->withHeaders(['Accept-Language' => 'id'])->get('/id/articles/'.$richArticle->slug)
        ->assertSuccessful()
        ->assertSee('<h2>Subjudul Rich Text</h2>', false)
        ->assertSee('<strong>Isi artikel tebal</strong>', false);
});

test('public pages render seo metadata', function () {
    $article = Article::factory()->create();

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/')
        ->assertSuccessful()
        ->assertSee('<title>'.__('seo.home.title').'</title>', false)
        ->assertSee('<link rel="canonical" href="'.route('home').'"', false)
        ->assertSee('property="og:locale" content="id"', false)
        ->assertSee('property="og:locale:alternate" content="en"', false)
        ->assertSee('property="og:locale:alternate" content="zh_CN"', false)
        ->assertSee('name="description"', false)
        ->assertSee(__('site.tagline'))
        ->assertSee('property="og:type" content="website"', false);

    $this->withHeaders(['Accept-Language' => 'id'])->get('/articles/'.$article->slug)
        ->assertSuccessful()
        ->assertSee('<title>'.$article->title.' - '.__('site.company_name').'</title>', false)
        ->assertSee('property="og:type" content="article"', false)
        ->assertSee('property="article:published_time"', false)
        ->assertSee('"datePublished"', false)
        ->assertSee('"author"', false)
        ->assertSee('property="og:image" content="'.e($article->image_url).'"', false);
});

test('search page renders and accepts search query', function () {
    $product = Product::factory()->create();

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/search')
        ->assertSuccessful()
        ->assertSee(__('search.title'));

    $this->withHeaders(['Accept-Language' => 'en'])->get('/en/search')
        ->assertSuccessful()
        ->assertSee('Search');
});

test('search header form filters results by category', function () {
    Product::factory()->create([
        'name' => [
            'id' => 'HeaderUniqueProduct',
            'en' => 'HeaderUniqueProduct',
            'zh' => 'HeaderUniqueProduct',
        ],
    ]);
    Project::factory()->create([
        'name' => [
            'id' => 'HeaderUniqueProject',
            'en' => 'HeaderUniqueProject',
            'zh' => 'HeaderUniqueProject',
        ],
    ]);

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/search')
        ->assertSuccessful()
        ->assertSee('name="query"', false)
        ->assertSee('name="category"', false)
        ->assertSee(route('search'), false)
        ->assertSee(__('search.all_categories'));

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/search?query=HeaderUnique&category=product')
        ->assertSuccessful()
        ->assertSee('HeaderUniqueProduct')
        ->assertDontSee('HeaderUniqueProject');

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/search?query=HeaderUnique&category=all')
        ->assertSuccessful()
        ->assertSee('HeaderUniqueProduct')
        ->assertSee('HeaderUniqueProject');
});

test('cookie consent banner prepares google analytics without loading it immediately', function () {
    config(['services.google_analytics.measurement_id' => 'G-TEST123']);

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/')
        ->assertSuccessful()
        ->assertSee('x-data="cookieConsent"', false)
        ->assertSee('Privasi dan Cookie')
        ->assertSee('G-TEST123')
        ->assertDontSee('googletagmanager.com/gtag/js', false);
});

test('cookie consent banner can be disabled while analytics remains configured', function () {
    config([
        'services.cookie_consent.enabled' => false,
        'services.google_analytics.measurement_id' => 'G-TEST123',
    ]);

    $this->withHeaders(['CF-IPCountry' => 'ID'])->get('/')
        ->assertSuccessful()
        ->assertDontSee('data-cookie-consent', false)
        ->assertSee('cookieConsentEnabled', false)
        ->assertSee('G-TEST123');
});

test('media library images are used for article and product pages', function () {
    Storage::fake('public');

    $article = Article::factory()->create();
    $article
        ->addMedia(UploadedFile::fake()->image('article-cover.jpg'))
        ->toMediaCollection(Article::ImageCollection);

    $product = Product::factory()->create();
    $product
        ->addMedia(UploadedFile::fake()->image('product-main.jpg'))
        ->toMediaCollection(Product::MainImageCollection);

    expect($article->fresh()->image_url)->toContain('article-cover-web.webp')
        ->and($product->fresh()->main_image_url)->toContain('product-main-web.webp');

    $this->withHeaders(['Accept-Language' => 'id'])->get('/articles/'.$article->slug)
        ->assertSuccessful()
        ->assertSee('article-cover-web.webp');

    $this->withHeaders(['Accept-Language' => 'id'])->get('/products/'.$product->slug)
        ->assertSuccessful()
        ->assertSee('product-main-web.webp');
});

test('categories have their own translatable details and media', function () {
    Storage::fake('public');

    $category = ProductCategory::factory()->create([
        'description' => [
            'id' => 'Kategori plat baja untuk kebutuhan proyek.',
            'en' => 'Steel plate category for project needs.',
            'zh' => '项目用钢板类别。',
        ],
    ]);

    $category
        ->addMedia(UploadedFile::fake()->image('category-cover.jpg'))
        ->toMediaCollection(ProductCategory::ImageCollection);

    $category
        ->addMedia(UploadedFile::fake()->image('category-gallery.jpg'))
        ->toMediaCollection(ProductCategory::GalleryCollection);

    expect($category->fresh()->description)->toBe('Kategori plat baja untuk kebutuhan proyek.')
        ->and($category->fresh()->image_url)->toContain('category-cover-thumb.webp')
        ->and($category->fresh()->gallery_images)
        ->toHaveCount(1)
        ->and($category->fresh()->gallery_images[0]['url'])
        ->toContain('category-gallery-web.webp');
});

test('sitemap exposes localized public urls', function () {
    $product = Product::factory()->create();
    $article = Article::factory()->create();
    $project = Project::factory()->create();

    SitemapBuilder::default()->build();

    $products = File::get(public_path('sitemap_products.xml'));
    $articles = File::get(public_path('sitemap_articles.xml'));
    $projects = File::get(public_path('sitemap_projects.xml'));
    $static = File::get(public_path('sitemap_static.xml'));

    expect($static)->toContain(route('home'));
    expect($static)->toContain(route('about'));
    expect($static)->toContain(route('contact'));
    expect($products)->toContain(route('products.index'));
    expect($products)->toContain('/en/products/'.$product->slug);
    expect($articles)->toContain('/zh/articles/'.$article->slug);
    expect($projects)->toContain('/en/projects/'.$project->slug);
    expect($static)->toContain('hreflang="x-default"');
});

test('sitemap can be generated as a static public file', function () {
    $product = Product::factory()->create();
    $article = Article::factory()->create();
    $project = Project::factory()->create();

    $dir = public_path('sitemap-test');
    File::deleteDirectory($dir);

    $this->artisan('sitemap:generate', ['--dir' => 'sitemap-test'])
        ->assertSuccessful();

    expect(File::exists($dir.'/sitemap.xml'))->toBeTrue();
    expect(File::exists($dir.'/sitemap_products.xml'))->toBeTrue();
    expect(File::exists($dir.'/sitemap_articles.xml'))->toBeTrue();
    expect(File::exists($dir.'/sitemap_projects.xml'))->toBeTrue();
    expect(File::exists($dir.'/sitemap_static.xml'))->toBeTrue();

    $products = File::get($dir.'/sitemap_products.xml');
    expect($products)->toContain('/en/products/'.$product->slug);

    $articles = File::get($dir.'/sitemap_articles.xml');
    expect($articles)->toContain('/zh/articles/'.$article->slug);

    $projects = File::get($dir.'/sitemap_projects.xml');
    expect($projects)->toContain('/en/projects/'.$project->slug);

    File::deleteDirectory($dir);
});

test('sitemap builder generates valid xml with all static pages', function () {
    SitemapBuilder::default()->build();

    $static = File::get(public_path('sitemap_static.xml'));
    $index = File::get(public_path('sitemap.xml'));

    expect($index)->toContain('<sitemapindex');
    expect($index)->toContain('sitemap_static.xml');
    expect($static)->toContain('<urlset');
    expect($static)->toContain(route('home'));
    expect($static)->toContain(route('about'));
    expect($static)->toContain(route('contact'));
    expect($static)->toContain('hreflang="x-default"');
});

test('contact form stores messages', function () {
    config()->set('services.recaptcha.site_key', 'test-site');
    config()->set('services.recaptcha.secret_key', 'test-secret');

    Http::fake([
        'https://www.google.com/recaptcha/api/siteverify' => Http::response([
            'success' => true,
            'score' => 0.9,
        ]),
    ]);

    Livewire::test(ContactForm::class)
        ->set('name', 'Budi')
        ->set('company', 'PT Contoh')
        ->set('phone', '08123456789')
        ->set('email', 'budi@example.com')
        ->set('subject', 'Permintaan Plat')
        ->set('message', 'Mohon info harga plat hitam.')
        ->set('recaptchaToken', 'fake-token')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('success', true)
        ->assertSet('name', '')
        ->assertSee('wire:submit="submit"', false)
        ->call('dismissStatus')
        ->assertSet('success', false);

    expect(ContactMessage::query()->where('phone', '08123456789')->exists())->toBeTrue();
});

test('contact form rejects invalid input', function () {
    Livewire::test(ContactForm::class)
        ->set('name', '   ')
        ->set('phone', 'abc')
        ->set('email', 'not-an-email')
        ->set('subject', '   ')
        ->set('message', '   ')
        ->call('submit')
        ->assertHasErrors(['name', 'phone', 'email', 'subject', 'message'])
        ->assertSet('success', false);

    expect(ContactMessage::count())->toBe(0);
});

test('contact form silently discards honeypot submissions', function () {
    Livewire::test(ContactForm::class)
        ->set('website', 'https://spam.example')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('success', true);

    expect(ContactMessage::count())->toBe(0);
});

test('contact form is rate limited', function () {
    for ($attempt = 0; $attempt < 5; $attempt++) {
        RateLimiter::hit('contact-form:127.0.0.1', 60);
    }

    Livewire::test(ContactForm::class)
        ->set('name', 'Budi')
        ->set('phone', '08123456789')
        ->set('subject', 'Permintaan Plat')
        ->set('message', 'Mohon info harga plat hitam.')
        ->call('submit')
        ->assertHasErrors(['rate_limit'])
        ->assertSet('success', false);

    expect(ContactMessage::count())->toBe(0);
});

test('contact form shows an error when saving fails', function () {
    $listener = 'eloquent.creating: '.ContactMessage::class;

    Event::listen($listener, fn () => throw new RuntimeException('Database unavailable.'));

    Livewire::test(ContactForm::class)
        ->set('name', 'Budi')
        ->set('phone', '08123456789')
        ->set('subject', 'Permintaan Plat')
        ->set('message', 'Mohon info harga plat hitam.')
        ->call('submit')
        ->assertHasErrors(['send'])
        ->assertSet('success', false)
        ->assertSee('wire:submit="submit"', false)
        ->call('dismissStatus')
        ->assertHasNoErrors();

    Event::forget($listener);

    expect(ContactMessage::count())->toBe(0);
});

test('contact form rejects a failed recaptcha', function () {
    config()->set('services.recaptcha.site_key', 'test-site');
    config()->set('services.recaptcha.secret_key', 'test-secret');

    Http::fake([
        'https://www.google.com/recaptcha/api/siteverify' => Http::response([
            'success' => false,
            'score' => 0.1,
        ]),
    ]);

    Livewire::test(ContactForm::class)
        ->set('name', 'Budi')
        ->set('phone', '08123456789')
        ->set('subject', 'Permintaan Plat')
        ->set('message', 'Mohon info harga plat hitam.')
        ->set('recaptchaToken', 'bad-token')
        ->call('submit')
        ->assertHasErrors(['recaptcha'])
        ->assertSet('success', false);

    expect(ContactMessage::count())->toBe(0);
});

test('localized public routes render in english and chinese', function () {
    Article::factory()->create();

    $this->get('/en/articles')
        ->assertSuccessful()
        ->assertSee('Latest Articles');

    $this->get('/zh/articles')
        ->assertSuccessful()
        ->assertSee('最新文章');
});

test('geoip detector redirects china visitors to chinese', function () {
    $this->withHeaders(['CF-IPCountry' => 'CN'])
        ->get('/contact')
        ->assertRedirect('/zh/contact');
});

test('geoip detector redirects us visitors to english', function () {
    $this->withHeaders(['CF-IPCountry' => 'US'])
        ->get('/contact')
        ->assertRedirect('/en/contact');
});

test('geoip detector keeps indonesia visitors on default locale', function () {
    $this->withHeaders(['CF-IPCountry' => 'ID'])
        ->get('/contact')
        ->assertSuccessful()
        ->assertSee('Kirimkan Pesan Anda');
});

test('geoip detector falls back to indonesia when country is missing or unsupported', function () {
    $this->withHeaders(['Accept-Language' => 'en'])->get('/contact')
        ->assertSuccessful()
        ->assertSee('Kirimkan Pesan Anda');

    $this->withHeaders(['CF-IPCountry' => 'DE'])->get('/contact')
        ->assertSuccessful()
        ->assertSee('Kirimkan Pesan Anda');
});

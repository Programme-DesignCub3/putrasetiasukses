<div>
    <div class="mx-auto flex max-w-3xl flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <label class="sr-only" for="search-query">{{ __('search.title') }}</label>
            <input
                id="search-query"
                type="search"
                wire:model.live.debounce.300ms="query"
                placeholder="{{ __('search.placeholder') }}"
                class="w-full bg-zinc-200 px-5 py-4 pr-14 text-lg font-semibold text-black placeholder-zinc-500"
                autofocus
            >
            <x-lucide-search class="pointer-events-none absolute right-5 top-1/2 h-6 w-6 -translate-y-1/2 text-zinc-500" aria-hidden="true" />
        </div>

        <div class="sm:w-48">
            <label class="sr-only" for="search-category">{{ __('search.category') }}</label>
            <select id="search-category" class="w-full bg-zinc-200 px-4 py-4 text-sm font-semibold text-black" wire:model.live="category">
                <option value="all">{{ __('search.all_categories') }}</option>
                <option value="product">{{ __('search.products') }}</option>
                <option value="article">{{ __('search.articles') }}</option>
                <option value="project">{{ __('search.projects') }}</option>
            </select>
        </div>
    </div>

    @if (strlen($query) > 0 && strlen($query) < 2)
        <p class="mt-8 text-center text-base font-semibold text-zinc-500">
            {{ __('search.min_chars') }}
        </p>
    @endif

    <div wire:loading.delay class="mt-12 flex items-center justify-center">
        <x-lucide-loader-circle class="h-8 w-8 animate-spin text-brand-red" />
    </div>

    @if (strlen($query) >= 2)
        <div
            wire:loading.class="opacity-50"
            class="mt-12 space-y-16"
        >
            @if (! $hasResults)
                <p class="text-center text-base font-semibold text-zinc-500">
                    {{ __('search.no_results', ['query' => $query]) }}
                </p>
            @endif

            @if (($category === 'all' || $category === 'product') && $products->isNotEmpty())
                <section>
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-2xl font-black text-black">{{ __('search.products') }}</h2>
                        <a href="{{ route('products.index') }}?search={{ urlencode($query) }}" class="text-sm font-bold uppercase text-brand-red hover:underline">
                            {{ __('search.view_all') }}
                        </a>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" x-data="staggerList">
                        @foreach ($products as $product)
                            <div wire:key="search-product-{{ $product->id }}" >
                                <x-products.product-card :product="$product" />
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if (($category === 'all' || $category === 'article') && $articles->isNotEmpty())
                <section>
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-2xl font-black text-black">{{ __('search.articles') }}</h2>
                        <a href="{{ route('articles.index') }}?search={{ urlencode($query) }}" class="text-sm font-bold uppercase text-brand-red hover:underline">
                            {{ __('search.view_all') }}
                        </a>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" x-data="staggerList">
                        @foreach ($articles as $article)
                            <div wire:key="search-article-{{ $article->id }}" >
                                <x-articles.article-card :article="$article" />
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if (($category === 'all' || $category === 'project') && $projects->isNotEmpty())
                <section>
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-2xl font-black text-black">{{ __('search.projects') }}</h2>
                        <a href="{{ route('projects.index') }}?search={{ urlencode($query) }}" class="text-sm font-bold uppercase text-brand-red hover:underline">
                            {{ __('search.view_all') }}
                        </a>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" x-data="staggerList">
                        @foreach ($projects as $project)
                            <div wire:key="search-project-{{ $project->id }}" >
                                <x-projects.project-card :project="$project" />
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    @endif
</div>

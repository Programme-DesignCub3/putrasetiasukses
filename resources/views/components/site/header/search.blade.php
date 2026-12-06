@props(['id' => 'header-search'])

@php
    $query = request('query', '');
    $category = request('category', 'all');
@endphp

<search {{ $attributes->merge(['class' => 'block w-full']) }}>
    <form class="flex min-w-0 items-center overflow-hidden rounded-md border" action="{{ route('search') }}" method="GET">
        <label class="sr-only" for="{{ $id }}-query">{{ __('search.title') }}</label>
        <input
            class="w-full min-w-0 flex-1 border-r px-3 py-2 text-sm font-semibold text-black placeholder-zinc-500"
            id="{{ $id }}-query" type="search" name="query" value="{{ $query }}"
            placeholder="{{ __('search.placeholder') }}" enterkeyhint="search">

        <label class="sr-only" for="{{ $id }}-category">{{ __('search.category') }}</label>
        <select
            class="shrink-0 border-r-4 border-transparent px-2 py-2 pr-2 text-xs font-semibold uppercase text-black md:w-auto"
            id="{{ $id }}-category" name="category">
            <option value="all" @selected($category === 'all')>{{ __('search.all_categories') }}</option>
            <option value="product" @selected($category === 'product')>{{ __('search.products') }}</option>
            <option value="article" @selected($category === 'article')>{{ __('search.articles') }}</option>
            <option value="project" @selected($category === 'project')>{{ __('search.projects') }}</option>
        </select>

        <button class="shrink-0 bg-black px-3 py-2 text-white" type="submit">
            <x-lucide-search class="size-5" aria-hidden="true" />
            <span class="sr-only">{{ __('search.submit') }}</span>
        </button>
    </form>
</search>

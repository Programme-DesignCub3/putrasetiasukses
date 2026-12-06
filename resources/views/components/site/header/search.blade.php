@props(['id' => 'header-search'])

@php
    $query = request('query', '');
    $category = request('category', 'all');
@endphp

<search {{ $attributes->merge(['class' => 'block w-full']) }}>
    <form class="flex min-w-0 items-center overflow-hidden rounded-xl border border-zinc-200 bg-white" action="{{ route('search') }}" method="GET">
        <label class="sr-only" for="{{ $id }}-query">{{ __('search.title') }}</label>
        <input
            class="clamp-[px,2.5,3] clamp-[py,2,2.5] min-w-0 flex-1 text-sm font-medium text-black placeholder-zinc-500 outline-none"
            id="{{ $id }}-query" type="search" name="query" value="{{ $query }}"
            placeholder="{{ __('search.placeholder') }}" enterkeyhint="search">

        <label class="sr-only" for="{{ $id }}-category">{{ __('search.category') }}</label>
        <select
            class="hidden max-w-28 shrink-0 border-l border-zinc-200 px-2 py-2 text-[11px] font-semibold uppercase text-zinc-700 sm:block"
            id="{{ $id }}-category" name="category">
            <option value="all" @selected($category === 'all')>{{ __('search.all_categories') }}</option>
            <option value="product" @selected($category === 'product')>{{ __('search.products') }}</option>
            <option value="article" @selected($category === 'article')>{{ __('search.articles') }}</option>
            <option value="project" @selected($category === 'project')>{{ __('search.projects') }}</option>
        </select>

        <button class="bg-brand-red hover:bg-brand-red-dark flex shrink-0 items-center justify-center self-stretch px-3 text-white transition" type="submit">
            <x-lucide-search class="size-4" aria-hidden="true" />
            <span class="sr-only">{{ __('search.submit') }}</span>
        </button>
    </form>
</search>

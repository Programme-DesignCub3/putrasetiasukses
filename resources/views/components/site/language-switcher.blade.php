@php
    $locales = config('localizer.supported_locales', []);
@endphp

<div class="flex items-center clamp-[gap,1,1.5]" aria-label="Language switcher">
    @foreach ($locales as $locale)
        @php
            $isActive = app()->getLocale() === $locale;
        @endphp

        <a href="{{ Route::localizedSwitcherUrl($locale) }}" lang="{{ str_replace('_', '-', $locale) }}"
            @class([
                'clamp-[px,2,2.5] clamp-[py,1.5,2] rounded-md text-nowrap text-[11px] font-black uppercase transition sm:text-xs',
                'bg-brand-red text-white' => $isActive,
                'bg-zinc-100 text-brand-ink hover:bg-brand-red hover:text-white' => !$isActive,
            ])>
            {{ __("site.language.{$locale}") }}
        </a>
    @endforeach
</div>

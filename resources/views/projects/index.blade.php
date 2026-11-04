@php
    $breadcrumbs = [
        ['name' => __('Home'), 'url' => route('home')],
        ['name' => __('Proyek'), 'url' => route('projects.index')],
    ];
@endphp

@push('schemas')
    <x-seo.breadcrumbs :items="$breadcrumbs" />
@endpush

<x-layouts.app active-section="projects">
    <main>
        {{-- <x-site.layout.page-hero :title="__('projects.title')" :image="asset('assets/contact-hero.png')" /> --}}

        <x-site.layout.container class="clamp-[py,48px,72px]">
            <div class="max-w-3xl">

                <x-site.section-heading class="text-left!" titleClass="text-brand-red!" subtitleClass="text-black!"
                    :level="2" :title="__('projects.title')" :subtitle="__('projects.intro')" />

            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" x-data="staggerFade">
                @foreach ($projects as $project)
                    <x-projects.project-card :project="$project" />
                @endforeach
            </div>
        </x-site.layout.container>
    </main>
</x-layouts.app>

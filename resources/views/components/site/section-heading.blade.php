@props([
    'title' => '',
    'level' => 2,
    'subtitle' => null,
    'prominent' => false,
    'class' => '',
    'titleClass' => '',
    'subtitleClass' => '',
])

<div x-data="scrollReveal" {{ $attributes->class('text-center clamp-[mb,4,6] text-white')->class($class) }}>
    <h{{ $level }} @class([
        'clamp-[text,2xl,4xl] font-semibold leading-tight' => !$prominent,
        'clamp-[text,3xl,6xl] font-semibold leading-tight' => $prominent,
        $titleClass,
    ])>
        {!! $title !!}
        </h{{ $level }}>

        @if ($subtitle)
            <div @class(['font-body clamp-[text,sm,base] mt-2 leading-relaxed', $subtitleClass])>{!! $subtitle !!}</div>
        @endif
</div>

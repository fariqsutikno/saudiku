{{--
|--------------------------------------------------------------------------
| Text Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen untuk body text, deskripsi, dan elemen tipografi spesial
| seperti highlight unik atau blockquote.
|
--}}

@props([
    'variant' => 'normal', // normal, large, small, quote, highlight
    'intent'  => 'neutral', // neutral, primary, secondary
])

@php
    $baseClasses = 'font-sans leading-relaxed';

    $variants = [
        'normal'    => 'text-sm text-neutral-600',
        'large'     => 'text-base text-neutral-700',
        'small'     => 'text-[10px] font-bold uppercase tracking-widest text-neutral-400',
        'quote'     => 'border-l-4 border-primary-500 pl-4 py-1 italic text-neutral-500 text-sm',
        'highlight' => 'relative inline-block',
    ][$variant] ?? $variants['normal'];
@endphp

@if($variant === 'highlight')
    <span {{ $attributes->merge(['class' => "relative inline-block"]) }}>
        <span class="relative z-10 font-bold px-1 italic text-neutral-900">{{ $slot }}</span>
        <span class="absolute bottom-0 left-0 w-full h-2 bg-secondary-500/30 -rotate-1"></span>
    </span>
@else
    <p {{ $attributes->merge(['class' => "{$baseClasses} {$variants}"]) }}>
        {{ $slot }}
    </p>
@endif

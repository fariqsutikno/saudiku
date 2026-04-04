{{--
|--------------------------------------------------------------------------
| Heading Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen untuk tipografi judul. H1-H3 menggunakan font Serif (Display),
| sedangkan H4 ke bawah menggunakan font Sans (Plus Jakarta Sans).
|
--}}

@props([
    'level'  => '1',       // 1, 2, 3, 4
    'intent' => 'neutral', // neutral, primary, gradient
])

@php
    /**
     * Mapping Tag & Style Berdasarkan Level
     */
    $levels = [
        '1' => ['tag' => 'h1', 'class' => 'font-display text-4xl md:text-5xl font-normal leading-tight'],
        '2' => ['tag' => 'h2', 'class' => 'font-display text-3xl md:text-4xl font-normal leading-tight'],
        '3' => ['tag' => 'h3', 'class' => 'font-display text-2xl font-semibold leading-snug'],
        '4' => ['tag' => 'h4', 'class' => 'font-sans text-xl font-bold leading-snug'],
    ][$level] ?? $levels['1'];

    /**
     * Mapping Warna (Intent)
     */
    $colors = [
        'neutral'  => 'text-neutral-900',
        'primary'  => 'text-primary-600',
        'gradient' => 'bg-gradient-to-r from-primary-600 to-primary-400 bg-clip-text text-transparent',
    ][$intent] ?? $colors['neutral'];
@endphp

<{{ $levels['tag'] }} {{ $attributes->merge(['class' => "{$levels['class']} {$colors}"]) }}>
    {{ $slot }}
</{{ $levels['tag'] }}>

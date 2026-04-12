{{--
|--------------------------------------------------------------------------
| Icon Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen pembungkus (wrapper) untuk menstandarisasi ukuran dan warna
| ikon SVG sesuai dengan design system Saudiku.
|
--}}

@props([
    'size'   => 'sm',      // xs, sm, md, lg
    'intent' => 'primary', // primary, danger, success, secondary, neutral, inherit
])

@php
    /**
     * Definisi Ukuran (Size)
     * Memetakan prop size ke class utility w/h Tailwind.
     */
    $sizeClasses = [
        'xs' => 'w-4 h-4 shrink-0',  // 16px
        'sm' => 'w-6 h-6 shrink-0',  // 24px
        'md' => 'w-8 h-8 shrink-0',  // 32px
        'lg' => 'w-12 h-12 shrink-0', // 48px
    ][$size] ?? $sizeClasses['sm'];

    /**
     * Definisi Warna (Intent)
     */
    $colors = [
        'primary'   => 'text-primary-500',
        'danger'    => 'text-danger-500',
        'success'   => 'text-success-500',
        'secondary' => 'text-secondary-500',
        'neutral'   => 'text-neutral-400',
        'inherit'   => '', // Mengikuti warna parent (useful di tombol/badge)
    ][$intent] ?? $colors['primary'];
@endphp

{{-- 
    Bungkus slot dengan class ukuran dan warna. 
    Menambahkan logic agar child <svg> selalu memiliki class w-full h-full
    agar proporsinya sesuai dengan pembungkusnya.
--}}
<div {{ $attributes->merge(['class' => "inline-block {$sizeClasses} {$colors}"]) }}>
    {{ $slot }}
</div>

<style>
    /* Styling khusus agar SVG di dalam komponen ini selalu mengikuti ukuran pembungkusnya */
    .inline-block.w-4.h-4 > svg,
    .inline-block.w-6.h-6 > svg,
    .inline-block.w-8.h-8 > svg,
    .inline-block.w-12.h-12 > svg {
        width: 100%;
        height: 100%;
        display: block;
    }
</style>

{{--
|--------------------------------------------------------------------------
| Badge Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen informasi ringkas untuk label, kategori, atau status.
| Mendukung varian solid, light (soft background), dan outline.
|
--}}

@props([
    'intent'  => 'primary', // primary, danger, success, secondary, neutral
    'variant' => 'light',   // solid, light, outline
    'size'    => 'md',      // sm, md
    'shape'   => 'pill',    // pill (rounded-full), square (rounded-md)
    'icon'    => null,      // Slot untuk icon pendukung
])

@php
    /**
     * Definisi Skema Warna (Intent)
     */
    $colors = [
        'primary'   => ['bg' => 'primary-500', 'text' => 'primary-500', 'border' => 'primary-500/30', 'light' => 'primary-50'],
        'danger'    => ['bg' => 'danger-500', 'text' => 'danger-500', 'border' => 'danger-500/30', 'light' => 'danger-50'],
        'success'   => ['bg' => 'success-500', 'text' => 'success-500', 'border' => 'success-500/30', 'light' => 'success-50'],
        'secondary' => ['bg' => 'secondary-500', 'text' => 'secondary-500', 'border' => 'secondary-500/30', 'light' => 'secondary-500/10'],
        'neutral'   => ['bg' => 'neutral-600', 'text' => 'neutral-600', 'border' => 'neutral-300', 'light' => 'neutral-100'],
    ][$intent] ?? $colors['primary'];

    /**
     * Definisi Style (Variant)
     */
    $variantClasses = [
        'solid'   => "bg-{$colors['bg']} text-white",
        'light'   => "bg-{$colors['light']} text-{$colors['text']}",
        'outline' => "bg-{$colors['light']} border border-{$colors['border']} text-{$colors['text']}",
    ][$variant] ?? $variantClasses['light'];

    /**
     * Definisi Bentuk (Shape)
     */
    $shapeClasses = [
        'pill'   => 'rounded-full',
        'square' => 'rounded-md',
    ][$shape] ?? $shapeClasses['pill'];

    /**
     * Definisi Ukuran (Size)
     */
    $sizeClasses = [
        'sm' => 'px-2 py-0.5 text-[9px]',
        'md' => 'px-2.5 py-1 text-[10px]',
    ][$size] ?? $sizeClasses['md'];

    $baseClasses = 'inline-flex items-center gap-1.5 font-bold uppercase tracking-wider whitespace-nowrap';
@endphp

<span {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses} {$sizeClasses} {$shapeClasses}"]) }}>
    @if(isset($icon) || $icon)
        <span class="shrink-0">
            {{ $icon }}
        </span>
    @endif
    
    <span>{{ $slot }}</span>
</span>

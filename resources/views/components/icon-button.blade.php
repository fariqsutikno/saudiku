{{--
|--------------------------------------------------------------------------
| Icon Button Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen tombol khusus icon tanpa teks. Mendukung bentuk sirkular (lingkaran)
| maupun square (kotak rounded) dengan integrasi state loading Livewire.
|
--}}

@props([
    'intent'   => 'primary', // primary, danger, success, secondary, neutral
    'variant'  => 'solid',   // solid, outline, ghost
    'size'     => 'md',      // sm, md, lg
    'shape'    => 'circle',  // circle, square
    'type'     => 'button',
    'href'     => null,
    'disabled' => false,
])

@php
    /**
     * Definisi Skema Warna (Intent)
     */
    $colors = [
        'primary'   => ['bg' => 'primary-500', 'text' => 'primary-500', 'border' => 'primary-500', 'hover' => 'primary-600', 'light' => 'primary-50'],
        'danger'    => ['bg' => 'danger-500', 'text' => 'danger-500', 'border' => 'danger-500', 'hover' => 'red-600', 'light' => 'danger-50'],
        'success'   => ['bg' => 'success-500', 'text' => 'success-500', 'border' => 'success-500', 'hover' => 'green-600', 'light' => 'success-50'],
        'secondary' => ['bg' => 'secondary-500', 'text' => 'secondary-500', 'border' => 'secondary-500', 'hover' => 'yellow-600', 'light' => 'secondary-500/10'],
        'neutral'   => ['bg' => 'neutral-100', 'text' => 'neutral-400', 'border' => 'neutral-300', 'hover' => 'neutral-200', 'light' => 'neutral-100'],
    ][$intent] ?? $colors['primary'];

    /**
     * Definisi Style (Variant)
     */
    $variantClasses = [
        'solid'   => "bg-{$colors['bg']} text-white hover:bg-{$colors['hover']} shadow-sm",
        'outline' => "border border-{$colors['border']}/30 text-{$colors['text']} hover:bg-{$colors['light']} hover:border-{$colors['border']}/60",
        'ghost'   => "text-{$colors['text']} hover:bg-{$colors['light']}",
    ][$variant] ?? $variantClasses['solid'];

    /**
     * Definisi Bentuk (Shape)
     */
    $shapeClasses = [
        'circle' => 'rounded-full',
        'square' => 'rounded-xl',
    ][$shape] ?? $shapeClasses['circle'];

    /**
     * Definisi Ukuran (Size)
     * Mengikuti standar 32px (sm), 40px (md), 48px (lg)
     */
    $sizeClasses = [
        'sm' => 'w-8 h-8',
        'md' => 'w-10 h-10',
        'lg' => 'w-12 h-12',
    ][$size] ?? $sizeClasses['md'];

    /**
     * Definisi Ukuran Icon (Berdasarkan Size Button)
     */
    $iconSizes = [
        'sm' => 'w-4 h-4',
        'md' => 'w-5 h-5',
        'lg' => 'w-6 h-6',
    ][$size] ?? $iconSizes['md'];

    $baseClasses = 'inline-flex items-center justify-center transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:active:scale-100';
    
    $tag = $href ? 'a' : 'button';
    $wireTarget = $attributes->get('wire:click');
@endphp

<{{ $tag }} 
    @if($href) 
        href="{{ $disabled ? 'javascript:void(0)' : $href }}" 
    @else 
        type="{{ $type }}" 
    @endif
    
    {{ $disabled ? 'disabled' : '' }}
    
    @if(!$href) wire:loading.attr="disabled" @endif

    {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses} {$sizeClasses} {$shapeClasses}"]) }}
>
    {{-- Indikator Loading --}}
    @if($wireTarget)
        <div wire:loading wire:target="{{ $wireTarget }}" class="animate-spin {{ $iconSizes }} border-2 border-current border-t-transparent rounded-full"></div>
    @endif

    {{-- Render Icon --}}
    <span @if($wireTarget) wire:loading.remove wire:target="{{ $wireTarget }}" @endif class="{{ $iconSizes }}">
        {{ $slot }}
    </span>
</{{ $tag }}>

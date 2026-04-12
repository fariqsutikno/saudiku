{{--
|--------------------------------------------------------------------------
| Loader Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
--}}

@props([
    'type'   => 'spinner', // spinner, spinner-track, dots
    'size'   => 'md',      // sm, md, lg
    'intent' => 'primary', // primary, neutral, white
])

@php
    /**
     * Definisi Ukuran (Size)
     */
    $sizeClasses = [
        'sm' => [
            'container' => 'h-4 w-4',
            'border'    => 'border-2',
            'dots'      => 'w-1.5 h-1.5',
        ],
        'md' => [
            'container' => 'h-8 w-8',
            'border'    => 'border-4',
            'dots'      => 'w-2 h-2',
        ],
        'lg' => [
            'container' => 'h-12 w-12',
            'border'    => 'border-[6px]',
            'dots'      => 'w-3 h-3',
        ],
    ][$size] ?? $sizeClasses['md'];

    /**
     * Definisi Warna (Intent)
     */
    $colors = [
        'primary' => 'border-primary-500 text-primary-500 bg-primary-500',
        'neutral' => 'border-neutral-600 text-neutral-600 bg-neutral-600',
        'white'   => 'border-white text-white bg-white',
    ][$intent] ?? $colors['primary'];

    $baseSpinner = "animate-spin rounded-full {$sizeClasses['container']} {$sizeClasses['border']}";
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center justify-center']) }}>
    
    @if($type === 'spinner')
        {{-- Spinner Standar (Satu sisi transparan) --}}
        <div class="{{ $baseSpinner }} {{ $colors }} border-t-transparent"></div>

    @elseif($type === 'spinner-track')
        {{-- Spinner dengan Background Track --}}
        <div class="{{ $baseSpinner }} border-neutral-200 !border-t-{{ $intent === 'white' ? 'white' : 'primary-500' }}"></div>

    @elseif($type === 'dots')
        {{-- Bouncing Dots --}}
        <div class="flex space-x-1.5 animate-pulse">
            <div class="{{ $sizeClasses['dots'] }} rounded-full {{ $colors }}"></div>
            <div class="{{ $sizeClasses['dots'] }} rounded-full {{ $colors }} [animation-delay:0.2s]"></div>
            <div class="{{ $sizeClasses['dots'] }} rounded-full {{ $colors }} [animation-delay:0.4s]"></div>
        @endif

    @endif
</div>

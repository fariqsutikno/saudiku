{{--
|--------------------------------------------------------------------------
| Skeleton Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen placeholder untuk indikator pemuatan data (Loading State).
| Mendukung berbagai bentuk (circle, line, block) dengan animasi pulse.
|
--}}

@props([
    'type'    => 'line',    // circle, line, block
    'count'   => 1,       // Jumlah baris/elemen yang dirender
    'width'   => 'w-full', // Custom width Tailwind (e.g., w-1/2, w-32)
    'height'  => null,    // Custom height Tailwind (e.g., h-20, h-4)
    'animate' => 'pulse',  // pulse, none
])

@php
    /**
     * Definisi Style Berdasarkan Type
     */
    $typeClasses = [
        'circle' => 'rounded-full shrink-0',
        'line'   => 'rounded',
        'block'  => 'rounded-lg',
    ][$type] ?? $typeClasses['line'];

    /**
     * Default Height jika tidak diisi manual
     */
    $defaultHeight = [
        'circle' => $height ?? 'h-10 w-10', // Circle biasanya butuh w = h
        'line'   => $height ?? 'h-4',
        'block'  => $height ?? 'h-24',
    ][$type] ?? 'h-4';

    $animationClass = $animate === 'pulse' ? 'animate-pulse' : '';
    $baseClasses = "bg-neutral-200 {$animationClass}";
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-2 ' . ($type === 'line' ? 'w-full' : '')]) }}>
    @for ($i = 0; $i < $count; $i++)
        <div 
            class="{{ $baseClasses }} {{ $typeClasses }} {{ $type === 'circle' ? $defaultHeight : "$width $defaultHeight" }}"
            @if($type === 'line' && $count > 1 && $i === $count - 1) 
                style="width: {{ rand(40, 80) }}%" 
            @endif
        ></div>
    @endfor
</div>

{{--
|--------------------------------------------------------------------------
| Avatar Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen untuk menampilkan foto profil user atau inisial.
| Mendukung berbagai ukuran (XS-XL) dan variasi ring/outline berwarna.
|
--}}

@props([
    'src'      => null,      // URL Gambar
    'initials' => '??',      // Inisial (Max 2 Karakter)
    'size'     => 'md',      // xs, sm, md, lg, xl
    'intent'   => 'primary', // primary, danger, success, secondary, neutral
    'border'   => false,     // Menampilkan ring/outline
])

@php
    /**
     * Definisi Skema Warna (Intent)
     * Digunakan untuk background (inisial) atau warna ring (outline).
     */
    $colors = [
        'primary'   => ['bg' => 'bg-primary-500', 'ring' => 'ring-primary-500', 'text' => 'text-white'],
        'danger'    => ['bg' => 'bg-danger-500', 'ring' => 'ring-danger-500', 'text' => 'text-white'],
        'success'   => ['bg' => 'bg-success-500', 'ring' => 'ring-success-500', 'text' => 'text-white'],
        'secondary' => ['bg' => 'bg-secondary-500', 'ring' => 'ring-secondary-500', 'text' => 'text-white'],
        'neutral'   => ['bg' => 'bg-neutral-300', 'ring' => 'ring-neutral-300', 'text' => 'text-neutral-600'],
    ][$intent] ?? $colors['primary'];

    /**
     * Definisi Ukuran (Size) & Tipografi Inisial
     */
    $sizeClasses = [
        'xs' => 'w-6 h-6 text-[8px]',
        'sm' => 'w-8 h-8 text-[10px]',
        'md' => 'w-10 h-10 text-xs',
        'lg' => 'w-16 h-16 text-xl',
        'xl' => 'w-24 h-24 text-3xl',
    ][$size] ?? $sizeClasses['md'];

    $borderClasses = $border ? "ring-2 {$colors['ring']} ring-offset-2" : "";
    $baseClasses = "relative inline-flex items-center justify-center shrink-0 rounded-full overflow-hidden font-bold uppercase tracking-tighter";
@endphp

<div {{ $attributes->merge(['class' => "{$baseClasses} {$sizeClasses} {$colors['bg']} {$colors['text']} {$borderClasses}"]) }}>
    @if($src)
        <img src="{{ $src }}" alt="{{ $initials }}" class="h-full w-full object-cover">
    @else
        <span>{{ substr($initials, 0, 2) }}</span>
    @endif
</div>

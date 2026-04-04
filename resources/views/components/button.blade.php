{{--
|--------------------------------------------------------------------------
| Button Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen tombol utama yang mendukung berbagai varian (solid, outline, ghost)
| serta integrasi otomatis dengan state loading Livewire.
|
--}}

@props([
    'intent'   => 'primary', // primary, danger, success, secondary, neutral
    'variant'  => 'solid',   // solid, outline, ghost
    'size'     => 'md',      // sm, md, lg, xl
    'type'     => 'button',  // button, submit, reset
    'href'     => null,      // Jika diisi, komponen akan merender tag <a>
    'disabled' => false,     // Menonaktifkan interaksi tombol
    'icon'     => null,      // Slot khusus untuk icon (bisa via attribute atau <x-slot>)
])

@php
    /**
     * Definisi Skema Warna (Intent)
     * Mengambil token warna dari tailwind.config.js yang sudah didefinisikan.
     */
    $colors = [
        'primary'   => ['bg' => 'primary-500', 'text' => 'primary-500', 'border' => 'primary-500', 'hover' => 'primary-600', 'light' => 'primary-50'],
        'danger'    => ['bg' => 'danger-500', 'text' => 'danger-500', 'border' => 'danger-500', 'hover' => 'red-600', 'light' => 'danger-50'],
        'success'   => ['bg' => 'success-500', 'text' => 'success-500', 'border' => 'success-500', 'hover' => 'green-600', 'light' => 'success-50'],
        'secondary' => ['bg' => 'secondary-500', 'text' => 'secondary-500', 'border' => 'secondary-500', 'hover' => 'yellow-600', 'light' => 'secondary-500/10'],
        'neutral'   => ['bg' => 'neutral-900', 'text' => 'neutral-600', 'border' => 'neutral-300', 'hover' => 'neutral-800', 'light' => 'neutral-100'],
    ][$intent] ?? $colors['primary'];

    /**
     * Definisi Style (Variant)
     */
    $variantClasses = [
        'solid'   => "bg-{$colors['bg']} text-white hover:bg-{$colors['hover']} shadow-sm",
        'outline' => "border border-{$colors['border']} text-{$colors['text']} hover:bg-{$colors['light']}",
        'ghost'   => "text-{$colors['text']} hover:bg-{$colors['light']}",
    ][$variant] ?? $variantClasses['solid'];

    /**
     * Definisi Ukuran (Size)
     */
    $sizeClasses = [
        'sm' => 'px-3 py-1.5 text-xs rounded-sm',
        'md' => 'px-4 py-2 text-sm rounded-md',
        'lg' => 'px-6 py-3 text-base rounded-lg font-bold',
        'xl' => 'px-8 py-4 text-lg rounded-xl font-extrabold',
    ][$size] ?? $sizeClasses['md'];

    /**
     * Base Styling & State Management
     */
    $baseClasses = 'inline-flex items-center justify-center gap-2 font-semibold transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:active:scale-100';
    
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
    
    {{-- Atribut otomatis untuk interaksi Livewire --}}
    @if(!$href) wire:loading.attr="disabled" @endif

    {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses} {$sizeClasses}"]) }}
>
    {{-- Indikator Loading: Hanya muncul saat aksi Livewire berlangsung --}}
    @if($wireTarget)
        <div wire:loading wire:target="{{ $wireTarget }}" class="animate-spin h-4 w-4 border-2 border-current border-t-transparent rounded-full"></div>
    @endif

    {{-- Render Icon: Akan disembunyikan otomatis saat state loading aktif --}}
    @if(isset($icon) || $icon)
        <span @if($wireTarget) wire:loading.remove wire:target="{{ $wireTarget }}" @endif>
            {{ $icon }}
        </span>
    @endif

    <span>{{ $slot }}</span>
</{{ $tag }}>
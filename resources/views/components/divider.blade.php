{{--
|--------------------------------------------------------------------------
| Divider Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen pemisah konten horizontal. Mendukung variasi garis solid, 
| dashed (putus-putus), serta penggunaan label teks di tengah.
|
--}}

@props([
    'label'  => null,    // Teks di tengah garis
    'type'   => 'solid', // solid, dashed
    'intent' => 'neutral', // neutral, primary
    'size'   => 'md',    // sm (untuk style 'End of Content'), md (standar)
])

@php
    /**
     * Definisi Warna Garis (Intent)
     */
    $colors = [
        'neutral' => 'bg-neutral-300 border-neutral-300',
        'primary' => 'bg-primary-500 border-primary-500',
    ][$intent] ?? $colors['neutral'];

    /**
     * Definisi Style Teks (Size)
     */
    $textClasses = [
        'sm' => 'text-[10px] text-neutral-400 font-bold uppercase tracking-widest',
        'md' => 'text-xs text-neutral-600 font-medium',
    ][$size] ?? $textClasses['md'];

    // Logic CSS untuk tipe garis
    $lineStyle = $type === 'dashed' ? "border-t border-dashed {$colors}" : "h-px {$colors}";
@endphp

<div {{ $attributes->merge(['class' => 'w-full my-6']) }}>
    @if($label)
        {{-- Divider dengan Label di Tengah --}}
        <div class="flex items-center gap-4">
            <div class="flex-1 {{ $lineStyle }}"></div>
            
            <span class="{{ $textClasses }} whitespace-nowrap">
                {{ $label }}
            </span>
            
            <div class="flex-1 {{ $lineStyle }}"></div>
        </div>
    @else
        {{-- Divider Garis Tunggal --}}
        <div class="{{ $lineStyle }} w-full"></div>
    @endif
</div>

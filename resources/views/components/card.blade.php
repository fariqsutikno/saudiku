{{--
|--------------------------------------------------------------------------
| Card Component - Saudiku Organism Library
|--------------------------------------------------------------------------
|
| Komponen kontainer utama yang fleksibel untuk berbagai kebutuhan UI.
| Mendukung varian layout, skema warna brand yang luas, serta fitur 
| Media Overlay untuk menampilkan teks di atas visual.
|
--}}

@props([
    'variant' => 'vertical', // vertical, horizontal
    'intent'  => 'white',    // white, primary, secondary, gold, danger, success, warning, info, gray
    'padding' => 'p-6',     // Default padding konten
    'href'    => null,      // Link utama untuk seluruh area card
])

@php
    /**
     * Definisi Skema Warna (Intent)
     * Mengacu pada Design Tokens Saudiku.
     */
    $backgrounds = [
        'white'     => 'bg-white border-neutral-100 shadow-sm',
        'primary'   => 'bg-primary-500 text-white border-transparent',
        'secondary' => 'bg-secondary-500 text-neutral-900 border-transparent',
        'gold'      => 'bg-amber-400 text-neutral-900 border-transparent', 
        'danger'    => 'bg-danger-500 text-white border-transparent',
        'success'   => 'bg-success-500 text-white border-transparent',
        'warning'   => 'bg-warning-500 text-white border-transparent',
        'info'      => 'bg-blue-500 text-white border-transparent',
        'gray'      => 'bg-neutral-100 border-neutral-200 text-neutral-600',
    ][$intent] ?? $backgrounds['white'];

    /**
     * Definisi Tata Letak (Variant)
     * Mengatur arah flexbox berdasarkan orientasi kartu.
     */
    $layoutClasses = [
        'vertical'   => 'flex-col',
        'horizontal' => 'flex-row items-center gap-4',
    ][$variant] ?? $layoutClasses['vertical'];

    /**
     * Base Styling & Interactive Logic
     * Menggunakan 'group' untuk trigger hover pada elemen internal.
     */
    $baseClasses = 'rounded-lg overflow-hidden relative transition-all duration-300 flex hover:shadow-md group';
    
    /**
     * Dynamic Tagging
     * Menghindari nested <a> jika card memiliki link utama.
     */
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} 
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => "{$baseClasses} {$backgrounds} {$layoutClasses}"]) }}
>
    {{-- Slot: Action Corner (Top-Right) --}}
    @if(isset($actionCorner))
        <div class="absolute top-3 right-3 z-30">
            {{ $actionCorner }}
        </div>
    @endif

    {{-- Slot: Media (Gambar / Visual) --}}
    @if(isset($media) || isset($overlay))
        <div class="relative {{ $variant === 'horizontal' ? 'flex-shrink-0 w-24 md:w-32' : 'w-full' }}">
            {{-- Render Gambar Utama --}}
            @if(isset($media))
                {{ $media }}
            @endif

            {{-- Slot: Overlay (Teks di atas gambar) --}}
            @if(isset($overlay))
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex flex-col justify-end p-5 z-10">
                    {{ $overlay }}
                </div>
            @endif
        </div>
    @endif

    {{-- Area Konten Utama --}}
    <div class="{{ $padding }} flex-1 flex flex-col h-full relative z-20">
        
        {{-- Slot: Badges (Chips baris atas) --}}
        @if(isset($badges))
            <div class="flex flex-wrap gap-2 mb-3">
                {{ $badges }}
            </div>
        @endif

        {{-- Slot Default (Isi Utama / x-heading & x-text) --}}
        <div class="flex-1 space-y-4">
            {{ $slot }}
        </div>

        {{-- Slot: Footer (Aksi / Harga) --}}
        @if(isset($footer))
            {{-- z-20 memastikan elemen tetap interaktif di atas link utama --}}
            <div class="mt-6 pt-4 border-t border-black/5 flex items-center justify-between relative z-20">
                {{ $footer }}
            </div>
        @endif
    </div>
</{{ $tag }}>

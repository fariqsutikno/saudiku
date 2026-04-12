{{--
|--------------------------------------------------------------------------
| Rating Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen untuk menampilkan skor penilaian (display) atau memberikan
| input penilaian (interactive). Mendukung integrasi Livewire.
|
--}}

@props([
    'value'    => 0,       // Skor rating (0-5)
    'max'      => 5,       // Maksimal bintang
    'reviews'  => null,    // Jumlah ulasan (opsional)
    'readonly' => true,    // true: tampilan saja, false: input radio
    'name'     => 'rating', // Nama field untuk input
    'badge'    => null,    // Label spesial (contoh: "Top Rated")
    'size'     => 'md',    // sm (untuk list), md (standar)
])

@php
    $sizeClasses = [
        'sm' => 'w-3.5 h-3.5',
        'md' => 'w-5 h-5',
        'lg' => 'w-8 h-8',
    ][$size] ?? $sizeClasses['md'];

    $containerSize = ($readonly && $size === 'sm') ? 'gap-1' : 'gap-2';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-3']) }}>
    @if($readonly)
        {{-- Mode: Display Only --}}
        <div class="flex items-center {{ $containerSize }}">
            <div class="flex items-center text-secondary-500">
                @for ($i = 1; $i <= $max; $i++)
                    <svg class="{{ $sizeClasses }} {{ $i <= round($value) ? 'text-secondary-500' : 'text-neutral-200' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                @endfor
            </div>
            
            @if($size !== 'sm')
                <span class="text-sm font-bold text-neutral-900">{{ number_format($value, 1) }}</span>
                @if($reviews)
                    <span class="text-xs text-neutral-400 font-medium">({{ $reviews }} Ulasan)</span>
                @endif
            @endif
        </div>

        @if($badge)
            <div class="flex items-center gap-1.5 bg-neutral-50 border border-neutral-100 px-2 py-1 rounded-md w-fit">
                <svg class="w-3.5 h-3.5 text-secondary-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                </svg>
                <span class="text-[11px] font-extrabold text-neutral-700 uppercase">{{ $badge }}</span>
            </div>
        @endif

    @else
        {{-- Mode: Interactive Input --}}
        <div class="flex flex-row-reverse justify-end items-center group/rating">
            @for ($i = $max; $i >= 1; $i--)
                <input 
                    type="radio" 
                    id="star-{{ $i }}-{{ $name }}" 
                    name="{{ $name }}" 
                    value="{{ $i }}" 
                    class="hidden peer/{{ $i }}"
                    {{ $value == $i ? 'checked' : '' }}
                    {{ $attributes->whereStartsWith('wire:model') }}
                >
                <label 
                    for="star-{{ $i }}-{{ $name }}" 
                    class="cursor-pointer text-neutral-200 transition-colors 
                        hover:text-secondary-400 
                        peer-checked/{{ $i }}:text-secondary-500
                        @for($j = $i + 1; $j <= $max; $j++) peer-checked/{{ $j }}:text-secondary-500 @endfor
                        @for($j = $i; $j <= $max; $j++) peer-hover/{{ $j }}:text-secondary-400 @endfor"
                >
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                </label>
            @endfor
            <span class="text-xs text-neutral-400 italic mr-4">Berikan Rating:</span>
        </div>
    @endif
</div>

{{--
|--------------------------------------------------------------------------
| Radio Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen seleksi tunggal (radio button) dengan desain kustom.
| Mendukung state validasi, label, dan animasi transisi pada indikator.
|
--}}

@props([
    'label'    => null,
    'name'     => null,    // Nama group radio
    'value'    => null,    // Nilai input
    'id'       => null,
    'helper'   => null,
    'state'    => null,    // error, success
    'message'  => null,    // Pesan feedback
    'disabled' => false,
    'required' => false,
])

@php
    // Generate ID unik jika tidak disediakan
    $id = $id ?? 'radio-' . ($name ?? Str::random(8)) . '-' . Str::slug($value);
    
    /**
     * Penentuan State Validasi
     */
    $currentState = $errors->has($name) ? 'error' : $state;
    $currentMessage = $errors->has($name) ? $errors->first($name) : $message;

    // Mapping Style Berdasarkan State
    $stateClasses = [
        'error'   => 'border-danger-500',
        'success' => 'border-success-500',
        'default' => 'border-neutral-300 peer-checked:border-primary-500',
    ][$currentState] ?? $stateClasses['default'];

    $labelClasses = $disabled ? 'text-neutral-400 cursor-not-allowed' : 'text-neutral-900 cursor-pointer';
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="flex items-center gap-3 group {{ $disabled ? 'cursor-not-allowed' : 'cursor-pointer' }}">
        {{-- Radio Input & Custom Indicator --}}
        <div class="relative flex items-center justify-center shrink-0">
            <input 
                {{ $attributes->merge([
                    'type'     => 'radio',
                    'name'     => $name,
                    'id'       => $id,
                    'value'    => $value,
                    'disabled' => $disabled,
                    'class'    => "peer appearance-none w-5 h-5 border-2 rounded-full bg-white transition-all duration-200 {$stateClasses} disabled:opacity-50 disabled:bg-neutral-50"
                ]) }}
            >
            
            {{-- Indikator Titik Tengah --}}
            <div class="absolute w-2.5 h-2.5 bg-primary-500 rounded-full scale-0 peer-checked:scale-100 transition-transform duration-200 peer-disabled:bg-neutral-300"></div>
        </div>

        {{-- Label Teks --}}
        @if($label)
            <span class="text-sm font-medium {{ $labelClasses }} select-none">
                {{ $label }}
                @if($required) <span class="text-danger-500 text-xs">*</span> @endif
            </span>
        @endif
    </label>

    {{-- Feedback Message --}}
    @if($currentState && $currentMessage)
        <div class="flex items-center gap-1.5 {{ $currentState === 'error' ? 'text-danger-500' : 'text-success-500' }} ml-8">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-xs font-medium">{{ $currentMessage }}</p>
        </div>
    @elseif($helper)
        <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-tight ml-8">{{ $helper }}</p>
    @endif
</div>

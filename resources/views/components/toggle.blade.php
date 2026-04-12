{{--
|--------------------------------------------------------------------------
| Toggle Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
--}}

@props([
    'label'    => null,
    'name'     => null,
    'id'       => null,
    'helper'   => null,
    'state'    => null,    // error, success
    'message'  => null,    // Pesan feedback untuk state
    'disabled' => false,
    'required' => false,
])

@php
    $id = $id ?? 'toggle-' . ($name ?? Str::random(8));
    
    /**
     * Logic Penentuan State
     */
    $currentState = $errors->has($name) ? 'error' : $state;
    $currentMessage = $errors->has($name) ? $errors->first($name) : $message;

    // Styling Berdasarkan State (Warna Border Container jika Error)
    $stateClasses = [
        'error'   => 'text-danger-500',
        'success' => 'text-success-500',
        'default' => 'text-primary-500',
    ][$currentState] ?? $stateClasses['default'];

    $labelClasses = $disabled ? 'text-neutral-400 cursor-not-allowed' : 'text-neutral-900 cursor-pointer';
@endphp

<div class="flex flex-col gap-1.5">
    <div class="flex items-center justify-between gap-4">
        {{-- Label Section --}}
        @if($label)
            <label for="{{ $id }}" class="text-sm font-semibold {{ $labelClasses }} select-none">
                {{ $label }}
                @if($required) <span class="text-danger-500 text-xs">*</span> @endif
            </label>
        @endif

        {{-- Toggle Switch Wrapper --}}
        <div class="relative inline-flex items-center">
            <input 
                {{ $attributes->merge([
                    'type' => 'checkbox',
                    'name' => $name,
                    'id'   => $id,
                    'disabled' => $disabled,
                    'class' => 'peer appearance-none w-10 h-5 bg-neutral-300 rounded-full checked:bg-primary-500 transition-colors duration-200 cursor-pointer outline-none focus:ring-2 focus:ring-primary-500/20 focus:ring-offset-1 disabled:cursor-not-allowed disabled:opacity-50'
                ]) }}
            >
            
            {{-- Sliding Circle --}}
            <span class="absolute top-1 left-1 w-3 h-3 bg-white rounded-full transition-transform duration-200 peer-checked:translate-x-5 pointer-events-none shadow-sm"></span>
        </div>
    </div>

    {{-- Feedback Message --}}
    @if($currentState && $currentMessage)
        <div class="flex items-center gap-1.5 {{ $stateClasses }} mt-1">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-xs font-medium">{{ $currentMessage }}</p>
        </div>
    @elseif($helper)
        <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-tight mt-1">{{ $helper }}</p>
    @endif
</div>

{{--
|--------------------------------------------------------------------------
| Checkbox Component - Saudiku Atomic Library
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
    $id = $id ?? 'checkbox-' . ($name ?? Str::random(8));
    
    /**
     * Logic Penentuan State
     */
    $currentState = $errors->has($name) ? 'error' : $state;
    $currentMessage = $errors->has($name) ? $errors->first($name) : $message;

    // Styling Berdasarkan State
    $stateClasses = [
        'error'   => 'border-danger-500 text-danger-500',
        'success' => 'border-success-500 text-success-500',
        'default' => 'border-neutral-300 text-primary-500',
    ][$currentState] ?? $stateClasses['default'];

    $labelClasses = $disabled ? 'text-neutral-400 cursor-not-allowed' : 'text-neutral-900 cursor-pointer';
@endphp

<div class="flex flex-col gap-1.5">
    <div class="flex items-start gap-3">
        <div class="relative flex items-center pt-0.5">
            {{-- Native Checkbox (Hidden but Accessible) --}}
            <input 
                {{ $attributes->merge([
                    'type' => 'checkbox',
                    'name' => $name,
                    'id'   => $id,
                    'disabled' => $disabled,
                    'class' => 'peer appearance-none w-5 h-5 border-2 rounded bg-white checked:bg-primary-500 checked:border-primary-500 transition-all cursor-pointer disabled:cursor-not-allowed disabled:opacity-50 ' . $stateClasses
                ]) }}
            >
            
            {{-- Custom Checkmark Icon (Visible when Checked) --}}
            <svg 
                class="absolute w-5 h-5 text-white p-1 pointer-events-none hidden peer-checked:block" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        {{-- Label Section --}}
        @if($label)
            <label for="{{ $id }}" class="text-sm font-medium {{ $labelClasses }} select-none">
                {{ $label }}
                @if($required) <span class="text-danger-500 text-xs">*</span> @endif
            </label>
        @endif
    </div>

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

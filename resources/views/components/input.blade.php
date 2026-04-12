{{--
|--------------------------------------------------------------------------
| Input Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
--}}

@props([
    'label'       => null,
    'name'        => null,    // Digunakan untuk wire:model dan ID fallback
    'type'        => 'text',  // text, password, email, number, dkk
    'placeholder' => null,
    'helper'      => null,    // Teks instruksi di bawah input
    'state'       => null,    // Manual override: success, warning, error
    'message'     => null,    // Pesan untuk state success/warning
    'required'    => false,
    'disabled'    => false,
    'id'          => null,
])

@php
    $id = $id ?? 'input-' . ($name ?? Str::random(8));
    
    /**
     * Logic Penentuan State & Message
     * Prioritas 1: Error dari Laravel ($errors)
     * Prioritas 2: Manual Prop (state & message)
     */
    $currentState = $errors->has($name) ? 'error' : $state;
    $currentMessage = $errors->has($name) ? $errors->first($name) : $message;

    $stateMap = [
        'error' => [
            'border' => 'border-danger-500',
            'bg'     => 'bg-danger-50',
            'ring'   => 'focus:ring-danger-500/20',
            'text'   => 'text-danger-500',
            'icon'   => 'M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z',
        ],
        'success' => [
            'border' => 'border-success-500',
            'bg'     => 'bg-success-50',
            'ring'   => 'focus:ring-success-500/20',
            'text'   => 'text-success-500',
            'icon'   => 'M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z',
        ],
        'warning' => [
            'border' => 'border-warning-500',
            'bg'     => 'bg-warning-50',
            'ring'   => 'focus:ring-warning-500/20',
            'text'   => 'text-warning-500',
            'icon'   => 'M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z',
        ],
        'default' => [
            'border' => 'border-neutral-300',
            'bg'     => 'bg-neutral-50',
            'ring'   => 'focus:ring-primary-500/20',
            'text'   => 'text-neutral-500',
            'icon'   => '',
        ]
    ];

    $style = $stateMap[$currentState] ?? $stateMap['default'];
    
    $baseClasses = 'w-full border rounded-md px-4 py-2 text-sm transition-all duration-200 outline-none focus:ring-2';
    $focusBorder = $currentState ? '' : 'focus:border-primary-500';
    $disabledClasses = $disabled ? 'opacity-50 cursor-not-allowed bg-neutral-100' : '';
@endphp

<div class="w-full space-y-1.5">
    @if($label)
        <label for="{{ $id }}" class="flex items-center gap-1 text-sm font-semibold text-neutral-900">
            {{ $label }}
            @if($required) <span class="text-danger-500 text-xs">*</span> @endif
        </label>
    @endif

    <div class="relative group">
        @if(isset($prefix))
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-neutral-400 group-focus-within:text-primary-500">
                {{ $prefix }}
            </div>
        @endif

        <input 
            {{ $attributes->merge([
                'type' => $type,
                'name' => $name,
                'id'   => $id,
                'placeholder' => $placeholder,
                'disabled'    => $disabled,
                'class'       => "{$baseClasses} {$style['border']} {$style['bg']} {$style['ring']} {$focusBorder} {$disabledClasses} " . (isset($prefix) ? 'pl-10' : '') . (isset($suffix) ? 'pr-10' : '')
            ]) }}
        >

        @if(isset($suffix))
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-neutral-400">
                {{ $suffix }}
            </div>
        @endif
    </div>

    {{-- Feedback Message Section --}}
    @if($currentState && $currentMessage)
        <div class="flex items-center gap-1.5 {{ $style['text'] }} mt-1">
            @if($style['icon'])
                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="{{ $style['icon'] }}" clip-rule="evenodd"></path>
                </svg>
            @endif
            <p class="text-xs font-medium">{{ $currentMessage }}</p>
        </div>
    @elseif($helper)
        <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-tight mt-1">{{ $helper }}</p>
    @endif
</div>

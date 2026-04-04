{{--
|--------------------------------------------------------------------------
| Datepicker Component - Saudiku Atomic Library
|--------------------------------------------------------------------------
|
| Komponen input tanggal menggunakan native browser datepicker dengan
| styling kustom agar selaras dengan design system Saudiku.
|
--}}

@props([
    'label'       => null,
    'name'        => null,
    'id'          => null,
    'placeholder' => null,
    'helper'      => null,
    'state'       => null,    // success, warning, error
    'message'     => null,    // Pesan feedback
    'required'    => false,
    'disabled'    => false,
])

@php
    $id = $id ?? 'date-' . ($name ?? Str::random(8));
    
    /**
     * Logic Penentuan State & Message
     */
    $currentState = $errors->has($name) ? 'error' : $state;
    $currentMessage = $errors->has($name) ? $errors->first($name) : $message;

    $stateMap = [
        'error' => [
            'border' => 'border-danger-500',
            'bg'     => 'bg-danger-50',
            'ring'   => 'focus:ring-danger-500/20',
            'text'   => 'text-danger-500',
        ],
        'success' => [
            'border' => 'border-success-500',
            'bg'     => 'bg-success-50',
            'ring'   => 'focus:ring-success-500/20',
            'text'   => 'text-success-500',
        ],
        'warning' => [
            'border' => 'border-warning-500',
            'bg'     => 'bg-warning-50',
            'ring'   => 'focus:ring-warning-500/20',
            'text'   => 'text-warning-500',
        ],
        'default' => [
            'border' => 'border-neutral-300',
            'bg'     => 'bg-neutral-50',
            'ring'   => 'focus:ring-primary-500/20',
            'text'   => 'text-neutral-500',
        ]
    ];

    $style = $stateMap[$currentState] ?? $stateMap['default'];
    $disabledClasses = $disabled ? 'opacity-50 cursor-not-allowed bg-neutral-100' : 'cursor-pointer';
@endphp

<div class="w-full space-y-1.5">
    {{-- Label Section --}}
    @if($label)
        <label for="{{ $id }}" class="flex items-center gap-1 text-sm font-semibold text-neutral-900">
            {{ $label }}
            @if($required) <span class="text-danger-500 text-xs">*</span> @endif
        </label>
    @endif

    <div class="relative group">
        <input 
            {{ $attributes->merge([
                'type'        => 'date',
                'name'        => $name,
                'id'          => $id,
                'disabled'    => $disabled,
                'class'       => "w-full border rounded-md px-4 py-2 text-sm transition-all duration-200 outline-none focus:ring-2 appearance-none {$style['border']} {$style['bg']} {$style['ring']} {$disabledClasses} text-neutral-700"
            ]) }}
        >

        {{-- Calendar Icon (Suffix) --}}
        <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-neutral-400 group-focus-within:text-primary-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </span>
    </div>

    {{-- Feedback / Helper Section --}}
    @if($currentState && $currentMessage)
        <div class="flex items-center gap-1.5 {{ $style['text'] }} mt-1">
            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-xs font-medium">{{ $currentMessage }}</p>
        </div>
    @elseif($helper)
        <p class="text-[10px] text-neutral-500 italic mt-1">{{ $helper }}</p>
    @endif
</div>

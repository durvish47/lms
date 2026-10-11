@props([
    'type' => 'success',
    'message' => '',
])

@php
    $styles = match ($type) {
        'error' => 'ui-toast ui-toast-error',
        'warning' => 'ui-toast ui-toast-warning',
        default => 'ui-toast ui-toast-success',
    };

    $icon = match ($type) {
        'error' => 'error',
        'warning' => 'warning',
        default => 'check',
    };
@endphp

<div
    x-data="{ open: true }"
    x-init="setTimeout(() => open = false, 4500)"
    x-show="open"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
    x-transition:leave-end="opacity-0 translate-y-2 scale-95"
    class="{{ $styles }}"
    role="{{ $type === 'error' ? 'alert' : 'status' }}"
    aria-live="{{ $type === 'error' ? 'assertive' : 'polite' }}"
>
    <x-icon :name="$icon" class="mt-0.5 h-5 w-5 text-current" />

    <div class="min-w-0 flex-1 text-sm font-medium leading-6">
        {{ $message }}
    </div>

    <button
        type="button"
        class="rounded-lg p-1 text-current/70 transition hover:bg-black/5 hover:text-current focus-visible:ring-2 focus-visible:ring-current/20"
        x-on:click="open = false"
        aria-label="Dismiss notification"
    >
        <span class="sr-only">Dismiss</span>
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
        </svg>
    </button>
</div>

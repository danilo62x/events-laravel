@props([
    'value' => '0',   {{-- Alpine expression for current value --}}
    'dec' => '',      {{-- @click expression to decrement --}}
    'inc' => '',      {{-- @click expression to increment --}}
    'min' => '0',
    'max' => '99',
])
{{-- Quantity stepper — mirrors events/react components/ui/QuantityStepper.tsx. --}}
<div class="inline-flex items-center rounded-lg border border-themed">
    <button type="button" @click="{{ $dec }}" :disabled="{{ $value }} <= {{ $min }}"
        class="flex h-9 w-9 items-center justify-center text-muted transition hover:text-heading disabled:opacity-40"
        aria-label="-">
        <x-icon name="minus" :size="16" />
    </button>
    <span class="w-10 text-center text-sm font-semibold text-heading" x-text="{{ $value }}"></span>
    <button type="button" @click="{{ $inc }}" :disabled="{{ $value }} >= {{ $max }}"
        class="flex h-9 w-9 items-center justify-center text-muted transition hover:text-heading disabled:opacity-40"
        aria-label="+">
        <x-icon name="plus" :size="16" />
    </button>
</div>

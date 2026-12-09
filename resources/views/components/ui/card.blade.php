@props([
    'variant' => 'default',
    'padding' => 'md',
])

@php
    $variantClasses = match ($variant) {
        'ice' => 'bg-[#fafbfc] text-[#0f172a] rounded-none border border-slate-300',
        'elevated' => 'bg-white text-[#0f172a] rounded-none border border-slate-300',
        default => 'bg-white text-[#0f172a] rounded-none border border-slate-300',
    };

    $paddingClasses = match ($padding) {
        'none' => '',
        'sm' => 'p-4',
        'lg' => 'p-6 sm:p-8',
        default => 'p-6',
    };
@endphp

<div {{ $attributes->merge(['class' => trim("{$variantClasses} {$paddingClasses}")]) }}>
    @isset($header)
        <div class="mb-4">
            {{ $header }}
        </div>
    @endisset

    {{ $slot }}

    @isset($footer)
        <div class="mt-4 pt-4 border-t border-border">
            {{ $footer }}
        </div>
    @endisset
</div>

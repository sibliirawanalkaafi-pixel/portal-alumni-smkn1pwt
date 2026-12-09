@props([
    'variant' => 'default',
    'padding' => 'md',
])

@php
    $variantClasses = match ($variant) {
        'ice' => 'bg-secondary text-secondary-foreground rounded-2xl border border-border',
        'elevated' => 'bg-card text-card-foreground rounded-[28px] border border-border shadow-sm',
        default => 'bg-card text-card-foreground rounded-2xl border border-border',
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

@props([
    'variant' => 'info',
])

@php
    $variantClasses = match ($variant) {
        'destructive' => 'border-rose-200 bg-rose-50 text-destructive',
        'neutral' => 'border-border bg-card text-muted-foreground',
        default => 'border-border bg-secondary text-foreground',
    };
@endphp

<div role="alert" {{ $attributes->merge(['class' => "rounded-none border px-4 py-3 text-sm {$variantClasses}"]) }}>
    {{ $slot }}
</div>

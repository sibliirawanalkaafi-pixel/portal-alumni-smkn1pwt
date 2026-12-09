@props([
    'variant' => 'default',
])

@php
    $variantClasses = match ($variant) {
        'secondary' => 'bg-secondary text-secondary-foreground border border-border',
        'ink' => 'bg-foreground text-white border border-foreground',
        'accent' => 'bg-[#f5c438] text-[#1c1b18] border border-[#f5c438]',
        'outline' => 'bg-card text-muted-foreground border border-border',
        'destructive' => 'bg-rose-50 text-destructive border border-rose-200',
        default => 'bg-[#dbeeff] text-[#0267c1] border border-[#b6dcff]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-lg px-2.5 py-0.5 text-[11px] font-semibold {$variantClasses}"]) }}>
    {{ $slot }}
</span>

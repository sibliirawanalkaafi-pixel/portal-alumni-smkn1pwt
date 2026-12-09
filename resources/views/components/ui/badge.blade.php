@props([
    'variant' => 'default',
])

@php
    $variantClasses = match ($variant) {
        'secondary' => 'bg-transparent text-[#475569] border border-slate-300',
        'ink' => 'bg-foreground text-white border border-foreground',
        'accent' => 'bg-transparent text-[#b45309] border border-amber-400',
        'outline' => 'bg-transparent text-muted-foreground border border-slate-300',
        'destructive' => 'bg-transparent text-destructive border border-rose-300',
        default => 'bg-transparent text-[#0084f4] border border-[#0084f4]/40',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-xs px-2 py-0.5 text-[11px] font-semibold {$variantClasses}"]) }}>
    {{ $slot }}
</span>

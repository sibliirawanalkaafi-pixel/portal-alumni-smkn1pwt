@props([
    'variant' => 'default',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $variantClasses = match ($variant) {
        'primary' => 'bg-primary hover:opacity-90 text-primary-foreground',
        'accent' => 'bg-accent hover:opacity-90 text-accent-foreground',
        'outline' => 'bg-card border border-border text-foreground hover:border-primary hover:text-primary',
        'ghost' => 'bg-transparent text-muted-foreground hover:bg-secondary hover:text-foreground',
        'destructive' => 'bg-destructive hover:opacity-90 text-destructive-foreground',
        'pill' => 'bg-card hover:bg-secondary text-foreground shadow-xs',
        'glass' => 'bg-white/18 hover:bg-white/28 backdrop-blur-md border border-white/35 text-white',
        default => 'bg-foreground hover:opacity-90 text-white',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-4 py-2 text-xs',
        'lg' => 'px-7 py-3.5 text-sm sm:text-[15px]',
        default => 'px-5 py-2.5 text-sm',
    };

    $radiusClass = $variant === 'pill' ? 'rounded-full' : 'rounded-none';
    $classes = "inline-flex items-center justify-center gap-1.5 {$radiusClass} font-semibold transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring/30 disabled:opacity-50 disabled:pointer-events-none {$variantClasses} {$sizeClasses}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

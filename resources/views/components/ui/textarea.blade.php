@props([
    'rows' => 3,
])

<textarea rows="{{ $rows }}"
    {{ $attributes->merge(['class' => 'w-full rounded-xl border border-input bg-secondary px-3.5 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:border-primary focus:bg-card focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring/30 transition']) }}>{{ $slot }}</textarea>

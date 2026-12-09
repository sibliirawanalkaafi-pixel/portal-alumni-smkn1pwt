<select {{ $attributes->merge(['class' => 'w-full rounded-xl border border-input bg-secondary px-3.5 py-2.5 text-sm text-foreground focus:border-primary focus:bg-card focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring/30 transition']) }}>
    {{ $slot }}
</select>

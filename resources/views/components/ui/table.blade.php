<div class="bg-card rounded-2xl border border-border overflow-hidden">
    <div class="overflow-x-auto">
        <table {{ $attributes->merge(['class' => 'min-w-full text-xs text-left']) }}>
            @isset($head)
                <thead class="bg-secondary border-b border-border text-muted-foreground uppercase">
                    {{ $head }}
                </thead>
            @endisset
            <tbody class="divide-y divide-border">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>

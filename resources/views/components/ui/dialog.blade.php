@props([
    'id' => 'dialog-'.uniqid(),
    'title' => '',
    'description' => null,
    'maxWidth' => 'max-w-md',
])

<div x-data="{ open: false }" {{ $attributes }}>
    @isset($trigger)
        <div @click="open = true; $nextTick(() => $refs.panel?.focus())" class="inline-block">
            {{ $trigger }}
        </div>
    @endisset

    <template x-teleport="body">
        <div x-show="open"
            x-cloak
            @keydown.escape.window="open = false"
            @click.self="open = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 backdrop-blur-xs p-4">
            <div x-ref="panel"
                tabindex="-1"
                role="dialog"
                aria-modal="true"
                aria-labelledby="{{ $id }}-title"
                @click.stop
                class="w-full {{ $maxWidth }} rounded-none bg-white text-[#0f172a] border border-slate-300 p-6 shadow-sm space-y-4 focus:outline-none">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 id="{{ $id }}-title" class="text-base font-bold text-foreground">{{ $title }}</h2>
                        @if ($description)
                            <p class="text-xs text-muted-foreground mt-1">{{ $description }}</p>
                        @endif
                    </div>
                    <button type="button" @click="open = false" aria-label="Tutup dialog"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-none border border-slate-300 bg-[#fafbfc] text-[#64748b] hover:text-[#0f172a] transition cursor-pointer shrink-0">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="text-sm text-foreground">
                    {{ $slot }}
                </div>

                @isset($footer)
                    <div class="pt-2 flex items-center justify-end gap-2">
                        {{ $footer }}
                    </div>
                @endisset
            </div>
        </div>
    </template>
</div>

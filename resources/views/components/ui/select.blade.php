@props([
    'placeholder' => 'Pilih opsi...',
])

<div
    x-data="{
        open: false,
        options: [],
        selectedValue: '',
        selectedLabel: @js($placeholder),
        init() {
            const sel = this.$refs.native;
            if (!sel) return;
            const syncFromDom = () => {
                this.options = Array.from(sel.options).map(opt => ({
                    value: opt.value,
                    label: opt.text.trim(),
                    disabled: opt.disabled,
                }));
                const current = Array.from(sel.options).find(o => o.selected) || sel.options[0];
                if (current) {
                    this.selectedValue = current.value;
                    this.selectedLabel = current.text.trim();
                }
            };
            syncFromDom();
            sel.addEventListener('change', () => syncFromDom());
        },
        choose(opt) {
            if (opt.disabled) return;
            this.selectedValue = opt.value;
            this.selectedLabel = opt.label;
            this.$refs.native.value = opt.value;
            this.$refs.native.dispatchEvent(new Event('change', { bubbles: true }));
            this.open = false;
        }
    }"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
    class="relative w-full"
>
    <select x-ref="native" tabindex="-1" aria-hidden="true"
        {{ $attributes->merge(['class' => 'sr-only']) }}>
        {{ $slot }}
    </select>

    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        class="w-full flex items-center justify-between gap-2 rounded-none border border-slate-300 bg-[#fafbfc] hover:bg-white px-3.5 py-2.5 text-sm text-[#0f172a] focus:border-[#0084f4] focus:bg-white focus:outline-none transition cursor-pointer text-left"
    >
        <span class="truncate" x-text="selectedLabel"></span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            class="h-4 w-4 text-[#64748b] shrink-0 transition-transform duration-200" :class="open ? 'rotate-180 text-[#0084f4]' : ''">
            <path d="m6 9 6 6 6-6"/>
        </svg>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        role="listbox"
        class="absolute left-0 right-0 z-50 mt-1 max-h-60 overflow-y-auto border border-slate-300 bg-white divide-y divide-slate-100 shadow-sm"
    >
        <template x-for="opt in options" :key="opt.value + '::' + opt.label">
            <button
                type="button"
                role="option"
                :disabled="opt.disabled"
                @click="choose(opt)"
                :aria-selected="(selectedValue === opt.value).toString()"
                :class="selectedValue === opt.value ? 'bg-[#0084f4]/10 text-[#0084f4] font-semibold' : 'text-[#0f172a] hover:bg-[#fafbfc]'"
                class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 text-left text-xs sm:text-sm transition cursor-pointer disabled:opacity-50"
            >
                <span class="truncate" x-text="opt.label"></span>
                <svg x-show="selectedValue === opt.value" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="h-3.5 w-3.5 text-[#0084f4] shrink-0">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
            </button>
        </template>
    </div>
</div>

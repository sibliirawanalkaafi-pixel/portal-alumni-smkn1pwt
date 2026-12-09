@props([
    'name',
    'value' => '',
    'options' => [],
    'placeholder' => 'Pilih opsi',
    'ariaLabel' => null,
    'rounded' => 'rounded-none',
])

@php
    $selectedValue = (string) ($value ?? '');
    $selectedLabel = $options[$selectedValue] ?? $placeholder;
@endphp

<div
    x-data="{
        open: false,
        selected: @js($selectedValue),
        label: @js($selectedLabel),
        choose(val, lbl) {
            this.selected = val;
            this.label = lbl;
            this.open = false;
        }
    }"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
    class="relative"
>
    <input type="hidden" name="{{ $name }}" :value="selected">

    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif
        class="w-full {{ $rounded }} bg-white border border-slate-300 hover:border-slate-400 px-4 py-2.5 text-left text-xs font-medium text-[#0f172a] flex items-center justify-between gap-2 focus:outline-none focus:border-[#0084f4] transition cursor-pointer"
    >
        <span x-text="label" class="truncate" :class="selected === '' ? 'text-[#64748b]' : 'text-[#0f172a] font-semibold'"></span>
        <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-[#64748b] shrink-0 transition-transform duration-200" :class="open ? 'rotate-180 text-[#0084f4]' : ''"></i>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-1 scale-[0.98]"
        class="absolute left-0 right-0 mt-1 z-40 {{ $rounded }} bg-white border border-slate-300 shadow-sm p-1 max-h-60 overflow-y-auto space-y-0.5"
    >
        <button
            type="button"
            @click="choose('', @js($placeholder))"
            :class="selected === '' ? 'bg-[#f2f6fb] text-[#0084f4] font-semibold' : 'text-[#475569] hover:bg-slate-50 hover:text-[#0f172a]'"
            class="w-full flex items-center justify-between gap-2 px-3 py-2 {{ $rounded }} text-xs text-left transition cursor-pointer"
        >
            <span class="truncate">{{ $placeholder }}</span>
            <i data-lucide="check" class="h-3.5 w-3.5 shrink-0" x-show="selected === ''"></i>
        </button>

        @foreach ($options as $optValue => $optLabel)
            <button
                type="button"
                @click="choose(@js((string) $optValue), @js($optLabel))"
                :class="selected === @js((string) $optValue) ? 'bg-[#f2f6fb] text-[#0084f4] font-semibold' : 'text-[#0f172a] hover:bg-slate-50'"
                class="w-full flex items-center justify-between gap-2 px-3 py-2 {{ $rounded }} text-xs text-left transition cursor-pointer"
            >
                <span class="truncate">{{ $optLabel }}</span>
                <i data-lucide="check" class="h-3.5 w-3.5 text-[#0084f4] shrink-0" x-show="selected === @js((string) $optValue)"></i>
            </button>
        @endforeach
    </div>
</div>

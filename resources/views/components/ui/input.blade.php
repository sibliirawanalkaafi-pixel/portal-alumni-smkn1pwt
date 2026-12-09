@props([
    'type' => 'text',
])

<input type="{{ $type }}"
    {{ $attributes->merge(['class' => 'w-full rounded-none border border-slate-300 bg-[#fafbfc] px-3.5 py-2.5 text-sm text-[#0f172a] placeholder:text-[#64748b] focus:border-[#0084f4] focus:bg-white focus-visible:outline-none transition']) }}>

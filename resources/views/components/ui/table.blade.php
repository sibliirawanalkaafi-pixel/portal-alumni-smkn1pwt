<div class="bg-white rounded-none border border-slate-300 overflow-hidden">
    <div class="overflow-x-auto">
        <table {{ $attributes->merge(['class' => 'min-w-full text-xs text-left']) }}>
            @isset($head)
                <thead class="bg-[#fafbfc] border-b border-slate-300 text-[#64748b] uppercase">
                    {{ $head }}
                </thead>
            @endisset
            <tbody class="divide-y divide-slate-200">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>

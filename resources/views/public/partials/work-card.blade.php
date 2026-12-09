<article data-motion-item class="group rounded-[26px] bg-[#f8fafc] border border-slate-200/90 p-3.5 sm:p-4 flex flex-col justify-between gap-3.5 hover:-translate-y-1 hover:border-[#0084f4]/40 hover:shadow-[0_18px_40px_-18px_rgba(2,103,193,0.18)] transition-all duration-300">
    <div class="rounded-2xl bg-white border border-slate-200/70 p-4 sm:p-5 space-y-3 flex-1">
        @if ($work['cover_image_url'])
            <a href="{{ route('public.karya.show', $work['slug']) }}" class="block overflow-hidden rounded-xl border border-slate-200/75 bg-[#f2f6fb]">
                <img src="{{ $work['cover_image_url'] }}" alt="{{ $work['title'] }}" class="w-full h-40 object-cover group-hover:scale-[1.03] transition-transform duration-500">
            </a>
        @endif

        <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
            <x-ui.badge variant="default">{{ $work['category_label'] }}</x-ui.badge>
            <a href="{{ route('public.jurusan.show', $work['major_slug']) }}" class="text-[#64748b] hover:text-[#0084f4] transition">{{ $work['major_code'] }}</a>
            @if ($work['period_label'])
                <span class="text-[#64748b]">&middot; {{ $work['period_label'] }}</span>
            @endif
        </div>

        <div>
            <h3 class="text-base font-bold text-[#0f172a] leading-snug">
                <a href="{{ route('public.karya.show', $work['slug']) }}" class="hover:text-[#0084f4] transition">
                    {{ $work['title'] }}
                </a>
            </h3>
            @if ($work['outcome_excerpt'])
                <p class="mt-1.5 text-xs text-[#64748b] leading-relaxed line-clamp-3">{{ $work['outcome_excerpt'] }}</p>
            @endif
        </div>

        @if ($work['skills'] !== [])
            <div class="flex flex-wrap gap-1.5">
                @foreach (array_slice($work['skills'], 0, 3) as $skill)
                    <a href="{{ route('public.keahlian.show', $skill['slug']) }}"
                        class="px-2.5 py-0.5 rounded-lg bg-[#f2f6fb] text-[#0084f4] text-[11px] font-semibold hover:bg-[#0084f4] hover:text-white transition">
                        {{ $skill['name'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="rounded-2xl bg-white border border-slate-200/70 px-4 py-3 flex items-center justify-between gap-2 text-xs">
        <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="text-[#64748b] font-semibold hover:text-[#0f172a] truncate transition">
            {{ $work['owner_name'] }} &middot; {{ $work['cohort_year'] }}
        </a>
        <a href="{{ route('public.karya.show', $work['slug']) }}" class="inline-flex items-center gap-1 font-semibold text-[#0084f4] hover:text-[#0267c1] shrink-0 transition">
            <span>Baca studi kasus</span>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5 group-hover:translate-x-0.5 transition-transform"></i>
        </a>
    </div>
</article>

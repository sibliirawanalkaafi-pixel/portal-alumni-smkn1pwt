<article data-motion-item class="group bg-white flex flex-col justify-between hover:bg-[#fafbfc] transition">
    <div>
        <a href="{{ route('public.karya.show', $work['slug']) }}" class="block overflow-hidden border-b border-slate-300 bg-[#f2f6fb]">
            @if (! empty($work['cover_image_url']))
                <img src="{{ $work['cover_image_url'] }}" alt="{{ $work['title'] }}" class="w-full h-48 object-cover group-hover:scale-[1.02] transition-transform duration-500">
            @else
                <div class="w-full h-48 flex flex-col items-center justify-center gap-2 text-[#64748b] bg-[#f2f6fb]">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">{{ $work['major_code'] }}</span>
                    <span class="text-xs font-medium">{{ $work['category_label'] }}</span>
                </div>
            @endif
        </a>

        <div class="p-6 sm:p-8 space-y-3.5">
            <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                <x-ui.badge variant="default">{{ $work['category_label'] }}</x-ui.badge>
                <a href="{{ route('public.jurusan.show', $work['major_slug']) }}" class="text-[#64748b] hover:text-[#0084f4] transition">{{ $work['major_code'] }}</a>
                @if ($work['period_label'])
                    <span class="text-[#64748b]">&middot; {{ $work['period_label'] }}</span>
                @endif
            </div>

            <div>
                <h3 class="text-lg font-bold text-[#0f172a] leading-snug">
                    <a href="{{ route('public.karya.show', $work['slug']) }}" class="group-hover:text-[#0084f4] transition">
                        {{ $work['title'] }}
                    </a>
                </h3>
                @if ($work['outcome_excerpt'])
                    <p class="mt-2 text-xs sm:text-sm text-[#64748b] leading-relaxed line-clamp-3">{{ $work['outcome_excerpt'] }}</p>
                @endif
            </div>

            @if (! empty($work['keywords']))
                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach (array_slice($work['keywords'], 0, 3) as $keyword)
                        <a href="{{ route('public.karya.index', ['q' => $keyword]) }}"
                            class="px-2 py-0.5 bg-transparent border border-slate-300 text-[#475569] text-[11px] font-medium hover:border-[#0084f4] hover:text-[#0084f4] transition">
                            #{{ $keyword }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="px-6 sm:px-8 py-4 border-t border-slate-200 flex items-center justify-between gap-2 text-xs">
        <div class="min-w-0 space-y-1">
            <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="block text-[#0f172a] font-semibold hover:text-[#0084f4] truncate transition">
                {{ $work['owner_name'] }} &middot; {{ $work['cohort_year'] }}
            </a>
            <div class="flex items-center gap-3 text-[11px] text-[#64748b]">
                <span class="inline-flex items-center gap-1" title="Dilihat">
                    <i data-lucide="eye" class="h-3 w-3"></i>
                    {{ number_format($work['views_count'] ?? 0) }}
                </span>
                <span class="inline-flex items-center gap-1" title="Disukai">
                    <i data-lucide="heart" class="h-3 w-3"></i>
                    {{ number_format($work['likes_count'] ?? 0) }}
                </span>
                <span class="inline-flex items-center gap-1" title="Komentar">
                    <i data-lucide="message-square" class="h-3 w-3"></i>
                    {{ number_format($work['comments_count'] ?? 0) }}
                </span>
            </div>
        </div>
        <a href="{{ route('public.karya.show', $work['slug']) }}" aria-label="Baca {{ $work['title'] }}"
            class="inline-flex h-8 w-8 items-center justify-center rounded-none border border-slate-300 text-[#0084f4] group-hover:border-[#0084f4] group-hover:bg-[#0084f4] group-hover:text-white transition shrink-0">
            <i data-lucide="chevron-right" class="h-4 w-4"></i>
        </a>
    </div>
</article>

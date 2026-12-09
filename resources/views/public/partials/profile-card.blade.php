<article class="bg-white rounded-2xl border border-slate-200/75 p-5 flex flex-col justify-between gap-4 hover:border-[#0084f4]/40 hover:shadow-sm transition">
    <div class="space-y-3">
        <div class="flex items-start gap-3">
            @if ($card['avatar_url'])
                <img src="{{ $card['avatar_url'] }}" alt="{{ $card['name'] }}" class="h-12 w-12 rounded-full object-cover border border-slate-200/75 shrink-0">
            @else
                <div class="h-12 w-12 rounded-full bg-[#f2f6fb] border border-[#0084f4]/15 text-[#0084f4] flex items-center justify-center font-bold text-sm shrink-0">
                    {{ strtoupper(substr($card['name'], 0, 2)) }}
                </div>
            @endif
            <div class="min-w-0">
                <h3 class="font-bold text-[#0f172a] truncate">
                    <a href="{{ route('public.alumni.show', $card['public_slug']) }}" class="hover:text-[#0084f4] transition">
                        {{ $card['name'] }}
                    </a>
                </h3>
                <p class="text-xs text-[#64748b] flex items-center gap-1.5 mt-0.5">
                    <a href="{{ route('public.jurusan.show', $card['major_slug']) }}" class="font-semibold text-[#0084f4] hover:underline">{{ $card['major_code'] }}</a>
                    <span>&middot;</span>
                    <a href="{{ route('public.angkatan.show', $card['cohort_year']) }}" class="hover:underline">Angkatan {{ $card['cohort_year'] }}</a>
                </p>
            </div>
        </div>

        @if ($card['headline'])
            <p class="text-sm text-[#0f172a] font-semibold leading-snug">{{ $card['headline'] }}</p>
        @endif

        <p class="text-xs text-[#64748b]">
            Status: <strong class="text-[#0f172a]">{{ $card['career_status_label'] }}</strong>
            @if ($card['current_company_or_campus'])
                di {{ $card['current_company_or_campus'] }}
            @endif
        </p>

        @if ($card['skills'] !== [])
            <div class="flex flex-wrap gap-1.5">
                @foreach (array_slice($card['skills'], 0, 4) as $skill)
                    <a href="{{ route('public.keahlian.show', $skill['slug']) }}"
                        class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $skill['is_verified'] ? 'bg-[#f2f6fb] text-[#0084f4] border border-[#0084f4]/20' : 'bg-slate-100 text-[#64748b]' }}">
                        {{ $skill['name'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <a href="{{ route('public.alumni.show', $card['public_slug']) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#0f172a] hover:text-[#0084f4] transition">
        <span>Lihat portofolio</span>
        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
    </a>
</article>

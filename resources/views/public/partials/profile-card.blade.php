<article class="group bg-white p-8 flex flex-col justify-between gap-6 hover:bg-[#fafbfc] transition">
    <div class="space-y-3.5">
        <div class="flex items-start gap-3">
            @if ($card['avatar_url'])
                <img src="{{ $card['avatar_url'] }}" alt="{{ $card['name'] }}" class="h-12 w-12 rounded-full object-cover border border-slate-300 shrink-0">
            @else
                <div class="h-12 w-12 rounded-full bg-[#fafbfc] border border-slate-300 text-[#0084f4] flex items-center justify-center font-bold text-sm shrink-0">
                    {{ strtoupper(substr($card['name'], 0, 2)) }}
                </div>
            @endif
            <div class="min-w-0">
                <h3 class="font-bold text-[#0f172a] truncate">
                    <a href="{{ route('public.alumni.show', $card['public_slug']) }}" class="group-hover:text-[#0084f4] transition">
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
                        class="px-2 py-0.5 bg-transparent text-[11px] font-medium border {{ $skill['is_verified'] ? 'text-[#0084f4] border-[#0084f4]/40' : 'text-[#64748b] border-slate-300' }}">
                        {{ $skill['name'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
        <a href="{{ route('public.alumni.show', $card['public_slug']) }}" class="text-xs font-semibold text-[#0f172a] group-hover:text-[#0084f4] transition">
            Lihat portofolio
        </a>
        <a href="{{ route('public.alumni.show', $card['public_slug']) }}" aria-label="Buka profil {{ $card['name'] }}"
            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] group-hover:border-[#0084f4] group-hover:bg-[#0084f4] group-hover:text-white transition">
            <i data-lucide="chevron-right" class="h-4 w-4"></i>
        </a>
    </div>
</article>

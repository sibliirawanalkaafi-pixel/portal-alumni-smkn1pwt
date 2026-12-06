<article class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between gap-4 hover:border-blue-400 hover:shadow-md transition">
    <div class="space-y-3">
        <div class="flex items-start gap-3">
            @if ($card['avatar_url'])
                <img src="{{ $card['avatar_url'] }}" alt="{{ $card['name'] }}" class="h-12 w-12 rounded-full object-cover border border-slate-200">
            @else
                <div class="h-12 w-12 rounded-full bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center font-extrabold text-sm shrink-0">
                    {{ strtoupper(substr($card['name'], 0, 2)) }}
                </div>
            @endif
            <div class="min-w-0">
                <h3 class="font-bold text-slate-900 truncate">
                    <a href="{{ route('public.alumni.show', $card['public_slug']) }}" class="hover:text-blue-600 transition">
                        {{ $card['name'] }}
                    </a>
                </h3>
                <p class="text-xs text-slate-500 flex items-center gap-1.5 mt-0.5">
                    <a href="{{ route('public.jurusan.show', $card['major_slug']) }}" class="font-semibold text-red-600 hover:underline">{{ $card['major_code'] }}</a>
                    <span>&bull;</span>
                    <a href="{{ route('public.angkatan.show', $card['cohort_year']) }}" class="hover:underline">Angkatan {{ $card['cohort_year'] }}</a>
                </p>
            </div>
        </div>

        @if ($card['headline'])
            <p class="text-sm text-slate-700 font-semibold leading-snug">{{ $card['headline'] }}</p>
        @endif

        <p class="text-xs text-slate-500">
            Status: <strong class="text-slate-800">{{ $card['career_status_label'] }}</strong>
            @if ($card['current_company_or_campus'])
                di {{ $card['current_company_or_campus'] }}
            @endif
        </p>

        @if ($card['skills'] !== [])
            <div class="flex flex-wrap gap-1.5">
                @foreach (array_slice($card['skills'], 0, 4) as $skill)
                    <a href="{{ route('public.keahlian.show', $skill['slug']) }}"
                        class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $skill['is_verified'] ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-700' }}">
                        {{ $skill['name'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <a href="{{ route('public.alumni.show', $card['public_slug']) }}" class="inline-flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-red-600 transition">
        <span>Lihat Portofolio</span>
        <span>&rarr;</span>
    </a>
</article>

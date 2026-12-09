@extends('layouts.app')

@section('title', $profile['name'].' — '.$profile['major_code'].' '.$profile['cohort_year'])

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="{{ str($profile['bio_narrative'])->limit(155)->value() }}">
    <link rel="canonical" href="{{ route('public.alumni.show', $profile['public_slug']) }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300">
        {{-- Breadcrumb Bar --}}
        <nav aria-label="Breadcrumb" class="px-6 sm:px-10 py-4 border-b border-slate-300 bg-[#fafbfc] text-xs text-[#64748b] flex flex-wrap gap-1.5">
            <a href="{{ url('/') }}" class="hover:text-[#0084f4] transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('public.jurusan.show', $profile['major_slug']) }}" class="hover:text-[#0084f4] transition">{{ $profile['major_name'] }}</a>
            <span>/</span>
            <a href="{{ route('public.angkatan.show', $profile['cohort_year']) }}" class="hover:text-[#0084f4] transition">Angkatan {{ $profile['cohort_year'] }}</a>
            <span>/</span>
            <span class="text-[#0f172a] font-semibold">{{ $profile['name'] }}</span>
        </nav>

        <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full">
            <span class="bg-slate-300"></span>
            <span class="bg-[#0084f4]"></span>
            <span class="bg-pink-400"></span>
            <span class="bg-violet-400"></span>
            <span class="bg-[#16a34a]"></span>
            <span class="bg-amber-400"></span>
        </div>

        {{-- Main Profile Split --}}
        <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300 border-b border-slate-300">
            {{-- Left: Identity, Bio & Skills --}}
            <div class="lg:col-span-8 p-8 sm:p-10 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center gap-5 pb-6 border-b border-slate-200">
                    @if ($profile['avatar_url'])
                        <img src="{{ $profile['avatar_url'] }}" alt="{{ $profile['name'] }}" class="h-20 w-20 rounded-full object-cover border border-slate-300 shrink-0">
                    @else
                        <div class="h-20 w-20 rounded-full bg-[#fafbfc] border border-slate-300 text-[#0084f4] flex items-center justify-center font-bold text-xl shrink-0">
                            {{ strtoupper(substr($profile['name'], 0, 2)) }}
                        </div>
                    @endif
                    <div class="space-y-1">
                        <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a] tracking-tight">{{ $profile['name'] }}</h1>
                        @if ($profile['headline'])
                            <p class="text-base text-[#0084f4] font-semibold">{{ $profile['headline'] }}</p>
                        @endif
                        <p class="text-xs sm:text-sm text-[#64748b]">
                            <a href="{{ route('public.jurusan.show', $profile['major_slug']) }}" class="font-semibold text-[#0f172a] hover:text-[#0084f4] hover:underline">{{ $profile['major_name'] }}</a>
                            &middot;
                            <a href="{{ route('public.angkatan.show', $profile['cohort_year']) }}" class="hover:underline">Angkatan {{ $profile['cohort_year'] }}</a>
                        </p>
                    </div>
                </div>

                <div class="space-y-2 max-w-3xl">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Profil &amp; Ringkasan Kompetensi</h2>
                    <p class="text-sm leading-relaxed text-[#334155] text-justify">{{ $profile['bio_narrative'] }}</p>
                </div>

                @if ($profile['skills'] !== [])
                    <div class="pt-2 space-y-2">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Keahlian</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($profile['skills'] as $skill)
                                <a href="{{ route('public.keahlian.show', $skill['slug']) }}"
                                    class="px-2.5 py-1 rounded-xs bg-transparent border text-xs font-semibold transition {{ $skill['is_verified'] ? 'text-[#0084f4] border-[#0084f4]/40 hover:border-[#0084f4]' : 'text-[#64748b] border-slate-300 hover:border-slate-400' }}">
                                    {{ $skill['name'] }}
                                    @if ($skill['is_verified']) &check; @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right: Status & Verified Certificates --}}
            <div class="lg:col-span-4 bg-[#fafbfc] divide-y divide-slate-300 flex flex-col">
                <div class="p-8 space-y-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Status Saat Ini</h2>
                    <div class="space-y-2 text-sm">
                        <p class="font-bold text-[#0f172a] text-base">{{ $profile['career_status_label'] }}</p>
                        @if ($profile['current_company_or_campus'])
                            <p class="text-[#475569]">{{ $profile['current_company_or_campus'] }}</p>
                        @endif
                    </div>
                </div>

                @if ($profile['certificates'] !== [])
                    <div class="p-8 space-y-4 flex-1">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Sertifikat Terverifikasi</h2>
                        <div class="divide-y divide-slate-200 border border-slate-300 bg-white">
                            @foreach ($profile['certificates'] as $cert)
                                <div class="p-4 space-y-1.5">
                                    <p class="font-bold text-xs text-[#0f172a]">{{ $cert['title'] }}</p>
                                    <p class="text-[11px] text-[#64748b]">{{ $cert['issuer_name'] }} &middot; {{ $cert['issuer_type'] }}</p>
                                    <x-ui.badge variant="default">
                                        <i data-lucide="award" class="h-3 w-3"></i>
                                        <span>Terverifikasi Sekolah</span>
                                    </x-ui.badge>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Portfolio Section --}}
        <section data-motion-reveal>
            <div class="px-8 sm:px-10 py-5 border-b border-slate-300 bg-[#fafbfc] flex items-center justify-between">
                <h2 class="text-base sm:text-lg font-bold text-[#0f172a]">Portofolio &amp; Studi Kasus Karya</h2>
                <span class="text-xs font-semibold text-[#64748b]">{{ count($profile['works']) }} karya</span>
            </div>

            @if ($profile['works'] !== [])
                <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-300">
                    @foreach ($profile['works'] as $work)
                        <article class="group p-8 sm:p-10 flex flex-col justify-between gap-5 hover:bg-[#fafbfc] transition">
                            <div class="space-y-3">
                                <x-ui.badge variant="default">{{ $work['category_label'] }}</x-ui.badge>
                                <h3 class="font-bold text-[#0f172a] text-lg leading-snug">
                                    <a href="{{ route('public.karya.show', $work['slug']) }}" class="group-hover:text-[#0084f4] transition">{{ $work['title'] }}</a>
                                </h3>
                                <p class="text-sm text-[#64748b] leading-relaxed text-justify">{{ $work['outcome_excerpt'] }}</p>
                                @if ($work['teacher_endorsement_note'])
                                    <x-ui.alert variant="info" class="text-xs px-3.5 py-2.5">
                                        <strong>Endorsement Guru:</strong> {{ $work['teacher_endorsement_note'] }}
                                    </x-ui.alert>
                                @endif
                            </div>

                            <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                                <a href="{{ route('public.karya.show', $work['slug']) }}" class="text-xs font-semibold text-[#0084f4] hover:underline">
                                    Baca studi kasus lengkap
                                </a>
                                <a href="{{ route('public.karya.show', $work['slug']) }}" aria-label="Buka {{ $work['title'] }}"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] group-hover:border-[#0084f4] group-hover:bg-[#0084f4] group-hover:text-white transition">
                                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="p-10 text-center text-sm text-[#64748b]">
                    Belum ada karya yang dipublikasikan.
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

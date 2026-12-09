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
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <nav aria-label="Breadcrumb" class="text-xs text-[#64748b] flex flex-wrap gap-1.5">
        <a href="{{ url('/') }}" class="hover:text-[#0084f4] transition">Beranda</a>
        <span>/</span>
        <a href="{{ route('public.jurusan.show', $profile['major_slug']) }}" class="hover:text-[#0084f4] transition">{{ $profile['major_name'] }}</a>
        <span>/</span>
        <a href="{{ route('public.angkatan.show', $profile['cohort_year']) }}" class="hover:text-[#0084f4] transition">Angkatan {{ $profile['cohort_year'] }}</a>
        <span>/</span>
        <span class="text-[#0f172a] font-semibold">{{ $profile['name'] }}</span>
    </nav>

    <x-ui.card data-motion-reveal variant="elevated" padding="lg" class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            @if ($profile['avatar_url'])
                <img src="{{ $profile['avatar_url'] }}" alt="{{ $profile['name'] }}" class="h-20 w-20 rounded-full object-cover border border-slate-200/75 shrink-0">
            @else
                <div class="h-20 w-20 rounded-full bg-[#f2f6fb] border border-[#0084f4]/20 text-[#0084f4] flex items-center justify-center font-bold text-xl shrink-0">
                    {{ strtoupper(substr($profile['name'], 0, 2)) }}
                </div>
            @endif
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a]">{{ $profile['name'] }}</h1>
                @if ($profile['headline'])
                    <p class="text-base text-[#0084f4] font-semibold mt-0.5">{{ $profile['headline'] }}</p>
                @endif
                <p class="text-sm text-[#64748b] mt-1">
                    <a href="{{ route('public.jurusan.show', $profile['major_slug']) }}" class="font-semibold text-[#0084f4] hover:underline">{{ $profile['major_name'] }}</a>
                    &middot;
                    <a href="{{ route('public.angkatan.show', $profile['cohort_year']) }}" class="hover:underline">Angkatan {{ $profile['cohort_year'] }}</a>
                    &middot; {{ $profile['career_status_label'] }}
                    @if ($profile['current_company_or_campus'])
                        ({{ $profile['current_company_or_campus'] }})
                    @endif
                </p>
            </div>
        </div>

        <div class="text-sm leading-relaxed text-[#0f172a] pt-2">
            <p>{{ $profile['bio_narrative'] }}</p>
        </div>

        @if ($profile['skills'] !== [])
            <div class="flex flex-wrap gap-2 pt-2">
                @foreach ($profile['skills'] as $skill)
                    <a href="{{ route('public.keahlian.show', $skill['slug']) }}"
                        class="px-3.5 py-1 rounded-full text-xs font-semibold {{ $skill['is_verified'] ? 'bg-[#f2f6fb] text-[#0084f4] border border-[#0084f4]/20' : 'bg-slate-100 text-[#64748b]' }}">
                        {{ $skill['name'] }}
                        @if ($skill['is_verified']) &check; @endif
                    </a>
                @endforeach
            </div>
        @endif
    </x-ui.card>

    <section data-motion-reveal class="space-y-4">
        <h2 class="text-xl font-bold text-[#0f172a]">Portofolio &amp; Studi Kasus Karya</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse ($profile['works'] as $work)
                <x-ui.card variant="default" padding="md" class="p-5 space-y-3 hover:border-[#0084f4]/40 transition">
                    <x-ui.badge variant="default">{{ $work['category_label'] }}</x-ui.badge>
                    <h3 class="font-bold text-[#0f172a] text-lg">
                        <a href="{{ route('public.karya.show', $work['slug']) }}" class="hover:text-[#0084f4] transition">{{ $work['title'] }}</a>
                    </h3>
                    <p class="text-sm text-[#64748b]">{{ $work['outcome_excerpt'] }}</p>
                    @if ($work['teacher_endorsement_note'])
                        <x-ui.alert variant="info" class="text-xs px-3 py-2">
                            <strong>Endorsement Guru:</strong> {{ $work['teacher_endorsement_note'] }}
                        </x-ui.alert>
                    @endif
                    <a href="{{ route('public.karya.show', $work['slug']) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#0084f4] hover:text-[#0267c1] transition">
                        <span>Baca studi kasus lengkap</span>
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </a>
                </x-ui.card>
            @empty
                <p class="text-sm text-[#64748b]">Belum ada karya yang dipublikasikan.</p>
            @endforelse
        </div>
    </section>

    @if ($profile['certificates'] !== [])
        <x-ui.card data-motion-reveal variant="default" padding="md" class="space-y-3">
            <h2 class="text-lg font-bold text-[#0f172a]">Sertifikat Kompetensi Terverifikasi</h2>
            <ul class="divide-y divide-slate-200/75 text-sm">
                @foreach ($profile['certificates'] as $cert)
                    <li class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <p class="font-semibold text-[#0f172a]">{{ $cert['title'] }}</p>
                            <p class="text-xs text-[#64748b]">{{ $cert['issuer_name'] }} &middot; {{ $cert['issuer_type'] }}</p>
                        </div>
                        <x-ui.badge variant="default">
                            <i data-lucide="award" class="h-3 w-3"></i>
                            <span>Terverifikasi Sekolah</span>
                        </x-ui.badge>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    @endif
</div>
@endsection

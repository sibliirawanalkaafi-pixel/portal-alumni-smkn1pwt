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
    <nav class="text-xs text-slate-500 flex flex-wrap gap-1.5">
        <a href="{{ url('/') }}" class="hover:text-blue-600">Beranda</a> /
        <a href="{{ route('public.jurusan.show', $profile['major_slug']) }}" class="hover:text-blue-600">{{ $profile['major_name'] }}</a> /
        <a href="{{ route('public.angkatan.show', $profile['cohort_year']) }}" class="hover:text-blue-600">Angkatan {{ $profile['cohort_year'] }}</a> /
        <span class="text-slate-900 font-semibold">{{ $profile['name'] }}</span>
    </nav>

    <section class="bg-white rounded-[28px] border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-5 relative overflow-hidden">
        <div class="absolute top-0 inset-x-0 h-1.5 tri-accent-bar"></div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-5 pt-1">
            @if ($profile['avatar_url'])
                <img src="{{ $profile['avatar_url'] }}" alt="{{ $profile['name'] }}" class="h-20 w-20 rounded-full object-cover border-2 border-blue-200">
            @else
                <div class="h-20 w-20 rounded-full bg-blue-50 border-2 border-blue-200 text-blue-700 flex items-center justify-center font-extrabold text-xl shrink-0">
                    {{ strtoupper(substr($profile['name'], 0, 2)) }}
                </div>
            @endif
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $profile['name'] }}</h1>
                @if ($profile['headline'])
                    <p class="text-base text-blue-600 font-semibold mt-0.5">{{ $profile['headline'] }}</p>
                @endif
                <p class="text-sm text-slate-500 mt-1">
                    <a href="{{ route('public.jurusan.show', $profile['major_slug']) }}" class="font-semibold text-red-600 hover:underline">{{ $profile['major_name'] }}</a>
                    &bull;
                    <a href="{{ route('public.angkatan.show', $profile['cohort_year']) }}" class="hover:underline">Angkatan {{ $profile['cohort_year'] }}</a>
                    &bull; {{ $profile['career_status_label'] }}
                    @if ($profile['current_company_or_campus'])
                        ({{ $profile['current_company_or_campus'] }})
                    @endif
                </p>
            </div>
        </div>

        <div class="prose prose-slate max-w-none text-sm leading-relaxed text-slate-700 pt-2">
            <p>{{ $profile['bio_narrative'] }}</p>
        </div>

        @if ($profile['skills'] !== [])
            <div class="flex flex-wrap gap-2 pt-2">
                @foreach ($profile['skills'] as $skill)
                    <a href="{{ route('public.keahlian.show', $skill['slug']) }}"
                        class="px-3.5 py-1 rounded-full text-xs font-semibold {{ $skill['is_verified'] ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-700' }}">
                        {{ $skill['name'] }}
                        @if ($skill['is_verified']) &check; @endif
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="space-y-4">
        <h2 class="text-xl font-extrabold text-slate-900">Portofolio &amp; Studi Kasus Karya</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse ($profile['works'] as $work)
                <article class="bg-white rounded-2xl border border-slate-200/80 p-5 space-y-3 hover:border-blue-300 transition">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700">{{ $work['category_label'] }}</span>
                    <h3 class="font-bold text-slate-900 text-lg">
                        <a href="{{ route('public.karya.show', $work['slug']) }}" class="hover:text-blue-600">{{ $work['title'] }}</a>
                    </h3>
                    <p class="text-sm text-slate-600">{{ $work['outcome_excerpt'] }}</p>
                    @if ($work['teacher_endorsement_note'])
                        <p class="text-xs text-amber-900 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2">
                            <strong>Endorsement Guru:</strong> {{ $work['teacher_endorsement_note'] }}
                        </p>
                    @endif
                    <a href="{{ route('public.karya.show', $work['slug']) }}" class="inline-block text-xs font-bold text-blue-600 hover:text-red-600">
                        Baca Studi Kasus Lengkap &rarr;
                    </a>
                </article>
            @empty
                <p class="text-sm text-slate-500">Belum ada karya yang dipublikasikan.</p>
            @endforelse
        </div>
    </section>

    @if ($profile['certificates'] !== [])
        <section class="bg-white rounded-2xl border border-slate-200/80 p-6 space-y-3">
            <h2 class="text-lg font-extrabold text-slate-900">Sertifikat Kompetensi Terverifikasi</h2>
            <ul class="divide-y divide-slate-200 text-sm">
                @foreach ($profile['certificates'] as $cert)
                    <li class="py-2.5 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $cert['title'] }}</p>
                            <p class="text-xs text-slate-500">{{ $cert['issuer_name'] }} &bull; {{ $cert['issuer_type'] }}</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">Terverifikasi Sekolah</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
@endsection

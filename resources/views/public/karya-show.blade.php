@extends('layouts.app')

@section('title', $work['title'].' — Karya '.$work['owner_name'])

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="{{ str($work['outcome_summary'])->limit(155)->value() }}">
    <link rel="canonical" href="{{ route('public.karya.show', $work['slug']) }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <nav aria-label="Breadcrumb" class="text-xs text-[#64748b] flex flex-wrap gap-1.5">
        <a href="{{ url('/') }}" class="hover:text-[#0084f4] transition">Beranda</a>
        <span>/</span>
        <a href="{{ route('public.jurusan.show', $work['major_slug']) }}" class="hover:text-[#0084f4] transition">{{ $work['major_name'] }}</a>
        <span>/</span>
        <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="hover:text-[#0084f4] transition">{{ $work['owner_name'] }}</a>
        <span>/</span>
        <span class="text-[#0f172a] font-semibold">{{ $work['title'] }}</span>
    </nav>

    <x-ui.card data-motion-reveal variant="elevated" padding="lg" class="space-y-6">
        <header class="space-y-2 border-b border-slate-200/75 pb-5">
            <x-ui.badge variant="default">{{ $work['category_label'] }}</x-ui.badge>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a]">{{ $work['title'] }}</h1>
            <p class="text-sm text-[#64748b]">
                Karya oleh <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="font-semibold text-[#0084f4] hover:underline">{{ $work['owner_name'] }}</a>
                &middot; <a href="{{ route('public.jurusan.show', $work['major_slug']) }}" class="font-semibold text-[#0f172a] hover:text-[#0084f4] hover:underline">{{ $work['major_name'] }}</a>
                &middot; <a href="{{ route('public.angkatan.show', $work['cohort_year']) }}" class="hover:underline">Angkatan {{ $work['cohort_year'] }}</a>
            </p>
        </header>

        @if ($work['cover_image_url'])
            <img src="{{ $work['cover_image_url'] }}" alt="{{ $work['title'] }}" class="w-full max-h-96 object-cover rounded-2xl border border-slate-200/75">
        @endif

        <div class="space-y-5 text-sm leading-relaxed text-[#0f172a]">
            <div>
                <h2 class="text-base font-bold text-[#0f172a] mb-1">Latar Belakang Masalah</h2>
                <p class="text-[#64748b]">{{ $work['problem_statement'] }}</p>
            </div>
            <div>
                <h2 class="text-base font-bold text-[#0f172a] mb-1">Proses Pengerjaan &amp; Peran</h2>
                <p class="text-[#64748b]">{{ $work['process_and_role'] }}</p>
            </div>
            <div>
                <h2 class="text-base font-bold text-[#0f172a] mb-1">Hasil &amp; Dampak</h2>
                <p class="text-[#64748b]">{{ $work['outcome_summary'] }}</p>
            </div>
        </div>

        @if ($work['teacher_endorsement_note'])
            <x-ui.alert variant="info">
                <strong>Catatan Endorsement Guru Produktif:</strong> {{ $work['teacher_endorsement_note'] }}
            </x-ui.alert>
        @endif

        @if ($work['skills'] !== [])
            <div class="flex flex-wrap gap-2 pt-2">
                @foreach ($work['skills'] as $skill)
                    <a href="{{ route('public.keahlian.show', $skill['slug']) }}" class="px-3.5 py-1 rounded-full bg-[#f2f6fb] hover:bg-[#0084f4] hover:text-white text-xs font-semibold text-[#0f172a] transition">
                        {{ $skill['name'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </x-ui.card>
</div>
@endsection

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
    <nav class="text-xs text-slate-500 flex flex-wrap gap-1.5">
        <a href="{{ url('/') }}" class="hover:text-blue-600">Beranda</a> /
        <a href="{{ route('public.jurusan.show', $work['major_slug']) }}" class="hover:text-blue-600">{{ $work['major_name'] }}</a> /
        <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="hover:text-blue-600">{{ $work['owner_name'] }}</a> /
        <span class="text-slate-900 font-semibold">{{ $work['title'] }}</span>
    </nav>

    <article class="bg-white rounded-[28px] border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-6 relative overflow-hidden">
        <div class="absolute top-0 inset-x-0 h-1.5 tri-accent-bar"></div>
        <header class="space-y-2 border-b border-slate-200 pb-5 pt-1">
            <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700">{{ $work['category_label'] }}</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $work['title'] }}</h1>
            <p class="text-sm text-slate-600">
                Karya oleh <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="font-bold text-blue-600 hover:underline">{{ $work['owner_name'] }}</a>
                &bull; <a href="{{ route('public.jurusan.show', $work['major_slug']) }}" class="font-semibold text-red-600 hover:underline">{{ $work['major_name'] }}</a>
                &bull; <a href="{{ route('public.angkatan.show', $work['cohort_year']) }}" class="hover:underline">Angkatan {{ $work['cohort_year'] }}</a>
            </p>
        </header>

        @if ($work['cover_image_url'])
            <img src="{{ $work['cover_image_url'] }}" alt="{{ $work['title'] }}" class="w-full max-h-96 object-cover rounded-2xl border border-slate-200">
        @endif

        <div class="space-y-5 text-sm leading-relaxed text-slate-700">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 mb-1">Latar Belakang Masalah</h2>
                <p>{{ $work['problem_statement'] }}</p>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-slate-900 mb-1">Proses Pengerjaan &amp; Peran</h2>
                <p>{{ $work['process_and_role'] }}</p>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-slate-900 mb-1">Hasil &amp; Dampak</h2>
                <p>{{ $work['outcome_summary'] }}</p>
            </div>
        </div>

        @if ($work['teacher_endorsement_note'])
            <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-950">
                <strong>Catatan Endorsement Guru Produktif:</strong> {{ $work['teacher_endorsement_note'] }}
            </div>
        @endif

        @if ($work['skills'] !== [])
            <div class="flex flex-wrap gap-2 pt-2">
                @foreach ($work['skills'] as $skill)
                    <a href="{{ route('public.keahlian.show', $skill['slug']) }}" class="px-3.5 py-1 rounded-full bg-slate-100 hover:bg-blue-50 hover:text-blue-700 text-xs font-semibold text-slate-700 transition">
                        {{ $skill['name'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </article>
</div>
@endsection

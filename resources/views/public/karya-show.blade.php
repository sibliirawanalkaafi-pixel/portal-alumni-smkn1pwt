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
        <a href="{{ url('/') }}" class="hover:underline">Beranda</a> /
        <a href="{{ route('public.jurusan.show', $work['major_slug']) }}" class="hover:underline">{{ $work['major_name'] }}</a> /
        <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="hover:underline">{{ $work['owner_name'] }}</a> /
        <span class="text-slate-800 font-medium">{{ $work['title'] }}</span>
    </nav>

    <article class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-6">
        <header class="space-y-2 border-b border-slate-200 pb-5">
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $work['category_label'] }}</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $work['title'] }}</h1>
            <p class="text-sm text-slate-600">
                Karya oleh <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="font-semibold text-indigo-600 hover:underline">{{ $work['owner_name'] }}</a>
                &bull; <a href="{{ route('public.jurusan.show', $work['major_slug']) }}" class="hover:underline">{{ $work['major_name'] }}</a>
                &bull; <a href="{{ route('public.angkatan.show', $work['cohort_year']) }}" class="hover:underline">Angkatan {{ $work['cohort_year'] }}</a>
            </p>
        </header>

        @if ($work['cover_image_url'])
            <img src="{{ $work['cover_image_url'] }}" alt="{{ $work['title'] }}" class="w-full max-h-96 object-cover rounded-xl border border-slate-200">
        @endif

        <div class="space-y-5 text-sm leading-relaxed text-slate-700">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-1">Latar Belakang Masalah</h2>
                <p>{{ $work['problem_statement'] }}</p>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-1">Proses Pengerjaan &amp; Peran</h2>
                <p>{{ $work['process_and_role'] }}</p>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-1">Hasil &amp; Dampak</h2>
                <p>{{ $work['outcome_summary'] }}</p>
            </div>
        </div>

        @if ($work['teacher_endorsement_note'])
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-900">
                <strong>Catatan Endorsement Guru Produktif:</strong> {{ $work['teacher_endorsement_note'] }}
            </div>
        @endif

        @if ($work['skills'] !== [])
            <div class="flex flex-wrap gap-2 pt-2">
                @foreach ($work['skills'] as $skill)
                    <a href="{{ route('public.keahlian.show', $skill['slug']) }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-indigo-50 text-xs font-medium text-slate-700">
                        {{ $skill['name'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </article>
</div>
@endsection

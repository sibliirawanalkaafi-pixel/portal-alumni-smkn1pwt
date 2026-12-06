@extends('layouts.app')

@section('title', 'Portal Kelulusan, Logbook Karya & Direktori Alumni SMK')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="Portal resmi cek kelulusan SKL digital, verifikasi kredensial HRD, logbook karya siswa, dan direktori alumni terverifikasi SMK Negeri 1 Nusantara.">
    <link rel="canonical" href="{{ url('/') }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<section class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-slate-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div class="space-y-5">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/30 border border-indigo-400/40">
                Rekam Jejak Talenta Vokasi Terverifikasi
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                Portal Kelulusan &amp; Showcase Karya Alumni SMK
            </h1>
            <p class="text-indigo-100 text-base leading-relaxed">
                Temukan lulusan SMK berkompeten dengan portofolio proyek nyata yang divalidasi Guru Produktif, atau akses SKL Digital resmi sekolah.
            </p>
            <div class="flex flex-wrap gap-3 pt-1">
                <a href="{{ route('public.alumni.index') }}" class="px-5 py-2.5 rounded-lg bg-white text-indigo-900 font-semibold text-sm hover:bg-indigo-50 transition">
                    Jelajahi Direktori Alumni
                </a>
                <a href="{{ route('cek-kelulusan.show') }}" class="px-5 py-2.5 rounded-lg bg-indigo-600 border border-indigo-400 text-white font-semibold text-sm hover:bg-indigo-500 transition">
                    Cek Kelulusan &amp; SKL
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('public.alumni.index') }}" class="bg-white/10 backdrop-blur rounded-2xl border border-white/20 p-6 space-y-4">
            <h2 class="font-bold text-lg">Cari Talenta atau Keahlian</h2>
            <input type="text" name="q" placeholder="Cari nama, keahlian (Laravel, MikroTik), atau bidang..."
                class="w-full rounded-lg bg-white text-slate-900 px-4 py-2.5 text-sm">
            <button type="submit" class="w-full rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-2.5 text-sm cursor-pointer">
                Cari Alumni
            </button>
        </form>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <section class="space-y-4">
        <h2 class="text-xl font-bold text-slate-900">Kompetensi Keahlian (Jurusan)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($majors as $major)
                <a href="{{ route('public.jurusan.show', $major->slug) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-indigo-300 transition">
                    <span class="text-xs font-bold text-indigo-600">{{ $major->code }}</span>
                    <h3 class="font-bold text-slate-900 mt-1">{{ $major->name }}</h3>
                    <p class="text-xs text-slate-500 mt-2">{{ $major->student_profiles_count }} profil publik</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900">Talenta &amp; Alumni Terverifikasi</h2>
            <a href="{{ route('public.alumni.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">Lihat Semua &rarr;</a>
        </div>
        @if ($featuredAlumni->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($featuredAlumni as $card)
                    @include('public.partials.profile-card', ['card' => $card])
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">Belum ada profil publik yang memenuhi kriteria publikasi.</p>
        @endif
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h2 class="font-bold text-slate-900">Direktori per Angkatan</h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($cohorts as $cohort)
                    <a href="{{ route('public.angkatan.show', $cohort->cohort_year) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-indigo-700 text-sm font-medium">
                        Angkatan {{ $cohort->cohort_year }} ({{ $cohort->total }})
                    </a>
                @endforeach
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h2 class="font-bold text-slate-900">Keahlian Populer</h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($skills as $skill)
                    <a href="{{ route('public.keahlian.show', $skill->slug) }}" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-indigo-50 hover:text-indigo-700 text-xs font-medium">
                        {{ $skill->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection

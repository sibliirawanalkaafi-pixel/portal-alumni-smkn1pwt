@extends('layouts.app')

@section('title', 'Portal Siswa & Alumni')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Portal {{ $profile->lifecycle_status->label() }}</h1>
            <p class="text-sm text-slate-600 mt-1">
                {{ $user->name }} &bull; {{ $profile->major->name }} ({{ $profile->cohort_year }}) &bull; Kelas/Status: <strong>{{ $profile->current_grade }}</strong>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('portal.profile.edit') }}" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Edit Profil &amp; Privasi</a>
            <a href="{{ route('portal.portfolios.index') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 hover:bg-slate-50 text-slate-800 text-sm font-semibold">Logbook Karya</a>
            <a href="{{ route('portal.certificates.index') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 hover:bg-slate-50 text-slate-800 text-sm font-semibold">Brankas Sertifikat</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900">Kelengkapan Gate Publikasi SEO</h2>
                @if ($profile->seo_indexable)
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Terindeks Publik (SEO Ready)</span>
                @else
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Belum Masuk Indeks Google</span>
                @endif
            </div>
            <p class="text-xs text-slate-500">Sesuai UU PDP dan kebijakan kualitas sekolah, profil tampil di pencarian Google hanya jika seluruh syarat berikut terpenuhi:</p>
            <ul class="space-y-2 text-sm">
                <li class="flex items-center gap-2">
                    <span class="{{ $seoChecklist['public_visibility'] ? 'text-emerald-600' : 'text-slate-400' }}">{{ $seoChecklist['public_visibility'] ? '✓' : '○' }}</span>
                    <span>Visibilitas profil diatur ke <strong>Publik</strong> (saat ini: {{ $profile->visibility->value }})</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="{{ $seoChecklist['guardian_consent'] ? 'text-emerald-600' : 'text-slate-400' }}">{{ $seoChecklist['guardian_consent'] ? '✓' : '○' }}</span>
                    <span>Persetujuan publikasi wali / opt-in UU PDP aktif</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="{{ $seoChecklist['bio_ok'] ? 'text-emerald-600' : 'text-slate-400' }}">{{ $seoChecklist['bio_ok'] ? '✓' : '○' }}</span>
                    <span>Narasi bio minimal 100 kata (saat ini: {{ $seoChecklist['bio_words'] }} kata)</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="{{ $seoChecklist['quality_work_ok'] ? 'text-emerald-600' : 'text-slate-400' }}">{{ $seoChecklist['quality_work_ok'] ? '✓' : '○' }}</span>
                    <span>Minimal 1 karya disetujui guru, tidak disembunyikan, dengan narasi &ge; 120 kata</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="{{ $seoChecklist['endorsement_or_cert_ok'] ? 'text-emerald-600' : 'text-slate-400' }}">{{ $seoChecklist['endorsement_or_cert_ok'] ? '✓' : '○' }}</span>
                    <span>Minimal 1 catatan endorsement guru atau 1 sertifikat terverifikasi</span>
                </li>
            </ul>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h2 class="text-lg font-bold text-slate-900">Ringkasan Akun</h2>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between">
                    <dt class="text-slate-500">Karya Logbook</dt>
                    <dd class="font-semibold">{{ $profile->portfolioItems->count() }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Sertifikat</dt>
                    <dd class="font-semibold">{{ $profile->certificates->count() }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Status Karir</dt>
                    <dd class="font-semibold">{{ $profile->career_status->label() }}</dd>
                </div>
            </dl>
            @if ($profile->visibility->value !== 'private')
                <a href="{{ url('/alumni/'.$profile->public_slug) }}" class="block text-center mt-4 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold">
                    Pratinjau Halaman Publik
                </a>
            @endif
        </div>
    </div>
</div>
@endsection

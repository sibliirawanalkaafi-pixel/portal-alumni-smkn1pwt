@extends('layouts.app')

@section('title', 'Panel Guru Produktif')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Panel Review Guru Produktif</h1>
        <p class="text-sm text-slate-600 mt-1">
            Jurusan binaan Anda: {{ $majors->pluck('name')->implode(', ') ?: 'Belum ditetapkan' }}
        </p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Antrean Review Karya Siswa</h2>
        <div class="divide-y divide-slate-200">
            @forelse ($portfolios as $portfolio)
                <div class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $portfolio->title }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $portfolio->studentProfile->user->name }} ({{ $portfolio->studentProfile->major->code }}) &bull;
                            Status: <strong>{{ $portfolio->approval_status->label() }}</strong>
                        </p>
                    </div>
                    <a href="{{ route('teacher.portfolios.show', $portfolio) }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold">
                        Periksa &amp; Beri Endorsement
                    </a>
                </div>
            @empty
                <p class="text-sm text-slate-500 py-4">Belum ada karya siswa pada jurusan binaan Anda.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Verifikasi Sertifikat Siswa</h2>
        <div class="divide-y divide-slate-200">
            @forelse ($certificates as $cert)
                <div class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $cert->title }} — {{ $cert->issuer_name }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $cert->studentProfile->user->name }} ({{ $cert->studentProfile->major->code }}) &bull;
                            Status: <strong>{{ $cert->verification_status->label() }}</strong>
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($cert->document_path)
                            <a href="{{ route('teacher.certificates.download', $cert) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-xs font-semibold">Lihat Dokumen</a>
                        @endif
                        <form method="POST" action="{{ route('teacher.certificates.verify', $cert) }}" class="inline-flex gap-1">
                            @csrf
                            <button type="submit" name="decision" value="verified" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold cursor-pointer">Verifikasi</button>
                            <button type="submit" name="decision" value="rejected" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold cursor-pointer">Tolak</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 py-4">Belum ada sertifikat untuk diverifikasi.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

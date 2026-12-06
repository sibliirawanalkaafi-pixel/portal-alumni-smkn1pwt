@extends('layouts.app')

@section('title', 'Verifikasi Kredensial Lulusan — HRD')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Verifikasi Resmi HRD &amp; Institusi</span>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $verification['student_name'] }}</h1>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                Status: {{ $verification['graduation_status'] }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-slate-500">Kompetensi Keahlian</dt>
                <dd class="font-semibold text-slate-900">{{ $verification['major_name'] }} ({{ $verification['major_code'] }})</dd>
            </div>
            <div>
                <dt class="text-slate-500">Tahun Lulus</dt>
                <dd class="font-semibold text-slate-900">{{ $verification['graduation_year'] }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Nomor SKL</dt>
                <dd class="font-semibold text-slate-900">{{ $verification['skl_number'] ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Predikat</dt>
                <dd class="font-semibold text-slate-900">{{ $verification['predicate'] ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Kode Verifikasi</dt>
                <dd class="font-mono text-xs text-slate-800">{{ $verification['verification_code'] }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Integritas Snapshot Sekolah</dt>
                <dd class="font-semibold {{ $verification['integrity_valid'] ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $verification['integrity_valid'] ? 'Terverifikasi (SHA-256 Valid)' : 'Tercatat' }}
                </dd>
            </div>
        </dl>

        <div class="border-t border-slate-200 pt-5">
            <h2 class="text-sm font-bold text-slate-900 mb-3">Sertifikat Kompetensi Terverifikasi</h2>
            @if ($verification['verified_certificates'] !== [])
                <ul class="space-y-2 text-sm">
                    @foreach ($verification['verified_certificates'] as $cert)
                        <li class="rounded-lg bg-slate-50 border border-slate-200 px-3.5 py-2.5 flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $cert['title'] }}</p>
                                <p class="text-xs text-slate-500">{{ $cert['issuer_name'] }} &bull; {{ $cert['issuer_type'] }}</p>
                            </div>
                            <span class="text-xs font-semibold text-emerald-700">Terverifikasi</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-slate-500">Tidak ada sertifikat tambahan terverifikasi.</p>
            @endif
        </div>
    </div>
</div>
@endsection

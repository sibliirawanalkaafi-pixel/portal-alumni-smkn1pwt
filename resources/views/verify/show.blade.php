@extends('layouts.app')

@section('title', 'Verifikasi Kredensial Lulusan — HRD')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-[28px] border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6 relative overflow-hidden">
        <div class="absolute top-0 inset-x-0 h-1.5 tri-accent-bar"></div>
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4 pt-1">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Verifikasi Resmi HRD &amp; Institusi</span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $verification['student_name'] }}</h1>
            </div>
            <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200">
                Status: {{ $verification['graduation_status'] }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-slate-500 text-xs">Kompetensi Keahlian</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $verification['major_name'] }} ({{ $verification['major_code'] }})</dd>
            </div>
            <div>
                <dt class="text-slate-500 text-xs">Tahun Lulus</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $verification['graduation_year'] }}</dd>
            </div>
            <div>
                <dt class="text-slate-500 text-xs">Nomor SKL</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $verification['skl_number'] ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500 text-xs">Predikat</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $verification['predicate'] ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500 text-xs">Kode Verifikasi</dt>
                <dd class="font-mono text-xs text-slate-800 mt-0.5">{{ $verification['verification_code'] }}</dd>
            </div>
            <div>
                <dt class="text-slate-500 text-xs">Integritas Snapshot Sekolah</dt>
                <dd class="font-bold mt-0.5 {{ $verification['integrity_valid'] ? 'text-blue-600' : 'text-amber-700' }}">
                    {{ $verification['integrity_valid'] ? 'Terverifikasi (SHA-256 Valid)' : 'Tercatat' }}
                </dd>
            </div>
        </dl>

        <div class="border-t border-slate-200 pt-5">
            <h2 class="text-sm font-bold text-slate-900 mb-3">Sertifikat Kompetensi Terverifikasi</h2>
            @if ($verification['verified_certificates'] !== [])
                <ul class="space-y-2 text-sm">
                    @foreach ($verification['verified_certificates'] as $cert)
                        <li class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $cert['title'] }}</p>
                                <p class="text-xs text-slate-500">{{ $cert['issuer_name'] }} &bull; {{ $cert['issuer_type'] }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs font-bold">Terverifikasi</span>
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

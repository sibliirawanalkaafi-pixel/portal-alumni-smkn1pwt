@extends('layouts.app')

@section('title', 'Verifikasi Kredensial Lulusan — HRD')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('hero_header')
<x-public.page-hero
    active="cek-kelulusan"
    title="Hasil Verifikasi Kredensial"
    subtitle="Validasi keaslian Surat Keterangan Lulus (SKL) Digital dan sertifikat kompetensi resmi SMK Negeri 1 Purwokerto."
/>
@endsection

@section('content')
<div class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300">
        <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full">
            <span class="bg-slate-300"></span>
            <span class="bg-[#0084f4]"></span>
            <span class="bg-pink-400"></span>
            <span class="bg-violet-400"></span>
            <span class="bg-[#16a34a]"></span>
            <span class="bg-amber-400"></span>
        </div>

        <header class="px-6 sm:px-10 py-8 border-b border-slate-300 bg-[#fafbfc] flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0084f4]">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                    <span>Verifikasi Resmi HRD &amp; Institusi</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a] tracking-tight">{{ $verification['student_name'] }}</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-ui.badge variant="default" class="px-3.5 py-1.5 text-xs">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                    <span>Status: {{ $verification['graduation_status'] }}</span>
                </x-ui.badge>
                <span class="px-3 py-1.5 border border-slate-300 bg-white text-xs font-semibold {{ $verification['integrity_valid'] ? 'text-[#16a34a]' : 'text-[#64748b]' }}">
                    {{ $verification['integrity_valid'] ? 'SHA-256 Valid' : 'Tercatat' }}
                </span>
            </div>
        </header>

        <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
            <div class="lg:col-span-7 p-8 sm:p-10 space-y-6">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Ringkasan Data Kredensial Sekolah</h2>
                <dl class="border border-slate-300 divide-y divide-slate-200 text-sm">
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                        <dt class="text-[#64748b]">Kompetensi Keahlian</dt>
                        <dd class="font-bold text-[#0f172a]">{{ $verification['major_name'] }} ({{ $verification['major_code'] }})</dd>
                    </div>
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                        <dt class="text-[#64748b]">Tahun Lulus</dt>
                        <dd class="font-bold text-[#0f172a]">{{ $verification['graduation_year'] }}</dd>
                    </div>
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                        <dt class="text-[#64748b]">Nomor SKL</dt>
                        <dd class="font-bold text-[#0f172a]">{{ $verification['skl_number'] ?? '-' }}</dd>
                    </div>
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                        <dt class="text-[#64748b]">Predikat</dt>
                        <dd class="font-bold text-[#0f172a]">{{ $verification['predicate'] ?? '-' }}</dd>
                    </div>
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                        <dt class="text-[#64748b]">Kode Verifikasi</dt>
                        <dd class="font-semibold text-xs text-[#0f172a]">{{ $verification['verification_code'] }}</dd>
                    </div>
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                        <dt class="text-[#64748b]">Integritas Snapshot Sekolah</dt>
                        <dd class="font-bold {{ $verification['integrity_valid'] ? 'text-[#0084f4]' : 'text-[#64748b]' }}">
                            {{ $verification['integrity_valid'] ? 'Terverifikasi (SHA-256 Valid)' : 'Tercatat' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5 p-8 sm:p-10 bg-[#fafbfc] space-y-6">
                <div class="space-y-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Sertifikat Kompetensi Terverifikasi</h2>
                    @if ($verification['verified_certificates'] !== [])
                        <ul class="border border-slate-300 bg-white divide-y divide-slate-200 text-sm">
                            @foreach ($verification['verified_certificates'] as $cert)
                                <li class="px-4 py-3.5 flex items-start justify-between gap-3">
                                    <div class="space-y-0.5">
                                        <p class="font-semibold text-[#0f172a]">{{ $cert['title'] }}</p>
                                        <p class="text-xs text-[#64748b]">{{ $cert['issuer_name'] }} &middot; {{ $cert['issuer_type'] }}</p>
                                    </div>
                                    <x-ui.badge variant="outline" class="text-[#0084f4] shrink-0">Terverifikasi</x-ui.badge>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="border border-slate-300 bg-white p-4 text-xs text-[#64748b]">
                            Tidak ada sertifikat tambahan terverifikasi.
                        </div>
                    @endif
                </div>

                <div class="border border-slate-300 bg-white p-4 space-y-3 text-xs">
                    <p class="text-[#64748b] leading-relaxed">
                        Sesuai ketentuan <strong class="text-[#0f172a]">UU PDP</strong>, halaman verifikasi ini tidak menampilkan NISN, tanggal lahir, alamat, maupun kontak pribadi siswa.
                    </p>
                    <a href="{{ route('verify.lookup') }}"
                        class="w-full inline-flex items-center justify-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2.5 font-semibold transition">
                        <i data-lucide="search" class="h-3.5 w-3.5"></i>
                        <span>Periksa Kode Verifikasi Lain</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

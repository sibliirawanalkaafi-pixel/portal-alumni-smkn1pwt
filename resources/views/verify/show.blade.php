@extends('layouts.app')

@section('title', 'Verifikasi Kredensial Lulusan — HRD')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12 space-y-4">
    <x-ui.card data-motion-reveal variant="elevated" padding="lg" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/75 pb-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#0084f4]">Verifikasi Resmi HRD &amp; Institusi</span>
                <h1 class="text-2xl font-bold text-[#0f172a] mt-1">{{ $verification['student_name'] }}</h1>
            </div>
            <x-ui.badge variant="default" class="px-3.5 py-1 text-xs">
                <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                <span>Status: {{ $verification['graduation_status'] }}</span>
            </x-ui.badge>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-[#64748b] text-xs">Kompetensi Keahlian</dt>
                <dd class="font-bold text-[#0f172a] mt-0.5">{{ $verification['major_name'] }} ({{ $verification['major_code'] }})</dd>
            </div>
            <div>
                <dt class="text-[#64748b] text-xs">Tahun Lulus</dt>
                <dd class="font-bold text-[#0f172a] mt-0.5">{{ $verification['graduation_year'] }}</dd>
            </div>
            <div>
                <dt class="text-[#64748b] text-xs">Nomor SKL</dt>
                <dd class="font-bold text-[#0f172a] mt-0.5">{{ $verification['skl_number'] ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[#64748b] text-xs">Predikat</dt>
                <dd class="font-bold text-[#0f172a] mt-0.5">{{ $verification['predicate'] ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[#64748b] text-xs">Kode Verifikasi</dt>
                <dd class="font-mono text-xs text-[#0f172a] mt-0.5">{{ $verification['verification_code'] }}</dd>
            </div>
            <div>
                <dt class="text-[#64748b] text-xs">Integritas Snapshot Sekolah</dt>
                <dd class="font-bold mt-0.5 {{ $verification['integrity_valid'] ? 'text-[#0084f4]' : 'text-[#64748b]' }}">
                    {{ $verification['integrity_valid'] ? 'Terverifikasi (SHA-256 Valid)' : 'Tercatat' }}
                </dd>
            </div>
        </dl>

        <div class="border-t border-slate-200/75 pt-5">
            <h2 class="text-sm font-bold text-[#0f172a] mb-3">Sertifikat Kompetensi Terverifikasi</h2>
            @if ($verification['verified_certificates'] !== [])
                <ul class="space-y-2 text-sm">
                    @foreach ($verification['verified_certificates'] as $cert)
                        <li class="rounded-xl bg-[#f2f6fb] border border-[#0084f4]/15 px-4 py-3 flex items-center justify-between gap-2">
                            <div>
                                <p class="font-semibold text-[#0f172a]">{{ $cert['title'] }}</p>
                                <p class="text-xs text-[#64748b]">{{ $cert['issuer_name'] }} &middot; {{ $cert['issuer_type'] }}</p>
                            </div>
                            <x-ui.badge variant="outline" class="text-[#0084f4]">Terverifikasi</x-ui.badge>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-[#64748b]">Tidak ada sertifikat tambahan terverifikasi.</p>
            @endif
        </div>

        <div class="pt-2 border-t border-slate-200/75 flex items-center justify-between text-xs">
            <a href="{{ route('verify.lookup') }}" class="font-semibold text-[#0084f4] hover:text-[#0267c1] transition">
                Periksa kode verifikasi lain
            </a>
            <span class="text-[#64748b]">Privasi dilindungi UU PDP</span>
        </div>
    </x-ui.card>
</div>
@endsection

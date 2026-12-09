@extends('layouts.dashboard')

@section('title', 'Panel Admin TU — SMK Negeri 1 Nusantara')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('admin.graduations.index')" variant="primary" size="md" data-motion-press>
        <i data-lucide="graduation-cap" class="h-3.5 w-3.5"></i>
        <span>Kelola Kelulusan &amp; Kunci Batch</span>
    </x-ui.button>
@endsection

@section('content')
@php
    $tracerTotal = max(array_sum($tracerStats), 1);
    $tracerRows = [
        ['label' => 'Bekerja', 'count' => $tracerStats['working']],
        ['label' => 'Kuliah / Studi Lanjut', 'count' => $tracerStats['studying']],
        ['label' => 'Wirausaha', 'count' => $tracerStats['entrepreneur']],
        ['label' => 'Mencari Peluang', 'count' => $tracerStats['seeking']],
        ['label' => 'Belum Diisi', 'count' => $tracerStats['unspecified']],
    ];
    $lockPct = (int) round(($lockedRecordsCount / max($graduationRecordsCount, 1)) * 100);
@endphp

<div class="space-y-6">
    {{-- Row 1: 8 Col Greeting + Batch Lock Readiness + 2 Quick Tiles | 4 Col 7-Day Calendar --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <x-ui.card variant="default" padding="md" class="lg:col-span-8 flex flex-col justify-between gap-5">
            <div>
                <x-ui.badge variant="accent">Tata Usaha &amp; Operator Sekolah</x-ui.badge>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1c1b18] mt-2">
                    Panel Administrasi Tata Usaha
                </h1>
                <p class="text-xs text-[#78716c] mt-1">
                    Kelola data kelulusan, nomor SKL, penguncian alumni, pengumuman resmi, jurusan, dan akun pengguna.
                </p>
            </div>

            <div class="rounded-2xl bg-[#f4f1ea] border border-[#e7e2d8] p-4 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-[#1c1b18]">Kesiapan Penguncian Kelulusan</span>
                    <span class="font-bold text-[#1c1b18] tabular-nums">{{ $lockedRecordsCount }}/{{ max($graduationRecordsCount, 1) }} terkunci ({{ $lockPct }}%)</span>
                </div>
                <div class="h-2 w-full rounded-full bg-[#e7e2d8] overflow-hidden">
                    <div class="h-full rounded-full bg-[#1c1b18]" style="width: {{ $lockPct }}%"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('admin.graduations.index') }}"
                    class="rounded-2xl bg-[#faf9f6] border border-[#e7e2d8] hover:border-[#1c1b18] p-4 flex items-center justify-between gap-3 transition">
                    <div>
                        <p class="text-xs font-bold text-[#1c1b18]">Kelola Kelulusan &amp; SKL</p>
                        <p class="text-[11px] text-[#78716c] mt-0.5">{{ $graduationRecordsCount }} data tercatat</p>
                    </div>
                    <span class="h-8 w-8 rounded-full bg-[#1c1b18] text-white flex items-center justify-center shrink-0">
                        <i data-lucide="graduation-cap" class="h-3.5 w-3.5"></i>
                    </span>
                </a>
                <a href="{{ route('admin.announcements.index') }}"
                    class="rounded-2xl bg-[#faf9f6] border border-[#e7e2d8] hover:border-[#1c1b18] p-4 flex items-center justify-between gap-3 transition">
                    <div>
                        <p class="text-xs font-bold text-[#1c1b18]">Pengumuman Sekolah</p>
                        <p class="text-[11px] text-[#78716c] mt-0.5">{{ $publishedAnnouncementsCount }} terpublikasi</p>
                    </div>
                    <span class="h-8 w-8 rounded-full bg-[#f5c438] text-[#1c1b18] flex items-center justify-center shrink-0">
                        <i data-lucide="megaphone" class="h-3.5 w-3.5"></i>
                    </span>
                </a>
            </div>
        </x-ui.card>

        <div class="lg:col-span-4">
            @include('layouts.partials.quest-calendar', ['announcements' => $announcements])
        </div>
    </div>

    {{-- Row 2 (5 / 3 / 4): Tracer Study Featured | 3 Stacked Metric Tiles | Audit Logs --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <x-ui.card variant="default" padding="md" class="lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#1c1b18]">Sebaran Tracer Study Alumni</h2>
                    <p class="text-xs text-[#78716c] mt-0.5">Status karir alumni lulus terkini.</p>
                </div>
                <x-ui.badge variant="accent">{{ $graduatedCount }} Alumni</x-ui.badge>
            </div>
            <div class="space-y-3">
                @foreach ($tracerRows as $idx => $row)
                    @php $pct = (int) round(($row['count'] / $tracerTotal) * 100); @endphp
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-[#1c1b18]">{{ $row['label'] }}</span>
                            <span class="text-[#78716c] tabular-nums">{{ $row['count'] }} ({{ $pct }}%)</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-[#f4f1ea] overflow-hidden">
                            <div class="h-full rounded-full {{ $idx === 0 ? 'bg-[#1c1b18]' : ($idx === 1 ? 'bg-[#f5c438]' : 'bg-[#78716c]') }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <div class="lg:col-span-3 flex flex-col gap-3">
            <div class="flex-1 rounded-2xl bg-white border border-[#e7e2d8] p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#78716c]">Alumni Lulus</p>
                    <p class="text-2xl font-bold text-[#1c1b18] tabular-nums mt-0.5">{{ $graduatedCount }}</p>
                </div>
                <span class="h-10 w-10 rounded-full bg-[#1c1b18] text-white flex items-center justify-center shrink-0">
                    <i data-lucide="graduation-cap" class="h-4 w-4"></i>
                </span>
            </div>

            <div class="flex-1 rounded-2xl bg-white border border-[#e7e2d8] p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#78716c]">Siswa Aktif</p>
                    <p class="text-2xl font-bold text-[#1c1b18] tabular-nums mt-0.5">{{ $activeStudentsCount }}</p>
                </div>
                <span class="h-10 w-10 rounded-full bg-[#f4f1ea] text-[#1c1b18] flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="h-4 w-4"></i>
                </span>
            </div>

            <div class="flex-1 rounded-2xl bg-white border border-[#e7e2d8] p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#78716c]">Jurusan Aktif</p>
                    <p class="text-2xl font-bold text-[#1c1b18] tabular-nums mt-0.5">{{ $majorsCount }}</p>
                </div>
                <span class="h-10 w-10 rounded-full bg-[#f4f1ea] text-[#1c1b18] flex items-center justify-center shrink-0">
                    <i data-lucide="building-2" class="h-4 w-4"></i>
                </span>
            </div>
        </div>

        <x-ui.card variant="default" padding="md" class="lg:col-span-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#1c1b18]">Log Aktivitas Audit Terbaru</h2>
                <span class="text-[11px] text-[#78716c]">{{ $recentAuditLogs->count() }} terakhir</span>
            </div>
            <div class="space-y-2">
                @forelse ($recentAuditLogs->take(4) as $log)
                    <div class="rounded-xl bg-[#f4f1ea] px-3 py-2 space-y-0.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold font-mono text-[#1c1b18] truncate">{{ $log->action }}</span>
                            <x-ui.badge variant="outline">{{ $log->created_at?->format('d M H:i') }}</x-ui.badge>
                        </div>
                        <p class="text-[11px] text-[#78716c]">
                            {{ $log->actor?->name ?? 'Sistem' }}
                            @if ($log->subject_type) &middot; {{ class_basename($log->subject_type) }} #{{ $log->subject_id }} @endif
                        </p>
                    </div>
                @empty
                    <p class="text-xs text-[#78716c]">Belum ada catatan aktivitas audit.</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>

    {{-- Row 3 (2 Col): Ringkasan Konten Sekolah + Akses Cepat Modul --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <x-ui.card variant="default" padding="md" class="lg:col-span-7 space-y-4">
            <h2 class="text-base font-bold text-[#1c1b18]">Ringkasan Konten Sekolah</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="rounded-2xl bg-[#f4f1ea] p-4">
                    <p class="text-xs text-[#78716c]">Karya Disetujui</p>
                    <p class="text-2xl font-bold text-[#1c1b18] tabular-nums mt-1">{{ $approvedWorksCount }}</p>
                </div>
                <div class="rounded-2xl bg-[#f4f1ea] p-4">
                    <p class="text-xs text-[#78716c]">Sertifikat Terverifikasi</p>
                    <p class="text-2xl font-bold text-[#1c1b18] tabular-nums mt-1">{{ $verifiedCertificatesCount }}</p>
                </div>
                <div class="rounded-2xl bg-[#f4f1ea] p-4">
                    <p class="text-xs text-[#78716c]">Pengumuman Terbit</p>
                    <p class="text-2xl font-bold text-[#1c1b18] tabular-nums mt-1">{{ $publishedAnnouncementsCount }}</p>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card variant="default" padding="md" class="lg:col-span-5 space-y-4">
            <h2 class="text-base font-bold text-[#1c1b18]">Akses Cepat Modul TU</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <x-ui.button :href="route('admin.announcements.index')" variant="outline" size="md" class="justify-start">
                    <i data-lucide="megaphone" class="h-3.5 w-3.5"></i>
                    <span>Pengumuman</span>
                </x-ui.button>
                <x-ui.button :href="route('admin.majors.index')" variant="outline" size="md" class="justify-start">
                    <i data-lucide="building-2" class="h-3.5 w-3.5"></i>
                    <span>Jurusan</span>
                </x-ui.button>
                <x-ui.button :href="route('admin.users.index')" variant="outline" size="md" class="justify-start">
                    <i data-lucide="users" class="h-3.5 w-3.5"></i>
                    <span>Pengguna</span>
                </x-ui.button>
            </div>
        </x-ui.card>
    </div>
</div>
@endsection

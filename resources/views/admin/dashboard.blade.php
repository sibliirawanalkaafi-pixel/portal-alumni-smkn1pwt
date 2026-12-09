@extends('layouts.dashboard')

@section('title', 'Panel Admin TU — SMK Negeri 1 Purwokerto')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('dashboard_cta')
    <a href="{{ route('admin.graduations.index') }}" data-motion-press
        class="inline-flex items-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2 text-xs font-semibold transition">
        <i data-lucide="graduation-cap" class="h-3.5 w-3.5"></i>
        <span>Kelola Kelulusan &amp; Kunci Batch</span>
    </a>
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
    {{-- Row 1: 8 Col Kotak Header + Batch Lock | 4 Col Calendar --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <div class="lg:col-span-8 bg-white border border-slate-300 flex flex-col justify-between">
            <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full">
                <span class="bg-slate-300"></span>
                <span class="bg-[#0084f4]"></span>
                <span class="bg-pink-400"></span>
                <span class="bg-violet-400"></span>
                <span class="bg-[#16a34a]"></span>
                <span class="bg-amber-400"></span>
            </div>

            <div class="p-6 space-y-5 flex-1 flex flex-col justify-between">
                <div class="space-y-2">
                    <x-ui.badge variant="default">Tata Usaha &amp; Operator Sekolah</x-ui.badge>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0f172a]">
                        Panel Administrasi Tata Usaha
                    </h1>
                    <p class="text-xs sm:text-sm text-[#64748b]">
                        Kelola data kelulusan, nomor SKL, penguncian alumni, pengumuman resmi, jurusan, dan akun pengguna.
                    </p>
                </div>

                <div class="border border-slate-300 bg-[#fafbfc] p-4 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-[#0f172a]">Kesiapan Penguncian Kelulusan</span>
                        <span class="font-bold text-[#0f172a] tabular-nums">{{ $lockedRecordsCount }}/{{ max($graduationRecordsCount, 1) }} terkunci ({{ $lockPct }}%)</span>
                    </div>
                    <div class="h-1.5 w-full bg-slate-200 overflow-hidden">
                        <div class="h-full bg-[#16a34a]" style="width: {{ $lockPct }}%"></div>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-300 grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-300">
                <a href="{{ route('admin.graduations.index') }}"
                    class="p-4 hover:bg-[#fafbfc] flex items-center justify-between gap-3 transition group">
                    <div>
                        <p class="text-xs font-bold text-[#0f172a] group-hover:text-[#0084f4] transition">Kelola Kelulusan &amp; SKL</p>
                        <p class="text-[11px] text-[#64748b] mt-0.5">{{ $graduationRecordsCount }} data tercatat</p>
                    </div>
                    <span class="h-8 w-8 border border-slate-300 bg-white text-[#0f172a] flex items-center justify-center shrink-0">
                        <i data-lucide="graduation-cap" class="h-3.5 w-3.5"></i>
                    </span>
                </a>
                <a href="{{ route('admin.announcements.index') }}"
                    class="p-4 hover:bg-[#fafbfc] flex items-center justify-between gap-3 transition group">
                    <div>
                        <p class="text-xs font-bold text-[#0f172a] group-hover:text-[#0084f4] transition">Pengumuman Sekolah</p>
                        <p class="text-[11px] text-[#64748b] mt-0.5">{{ $publishedAnnouncementsCount }} terpublikasi</p>
                    </div>
                    <span class="h-8 w-8 border border-slate-300 bg-white text-[#0084f4] flex items-center justify-center shrink-0">
                        <i data-lucide="megaphone" class="h-3.5 w-3.5"></i>
                    </span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-4">
            @include('layouts.partials.quest-calendar', ['announcements' => $announcements])
        </div>
    </div>

    {{-- Row 2 (5 / 3 / 4): Tracer Study | 3 Stacked Metric Cells | Audit Logs --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <div class="lg:col-span-5 bg-white border border-slate-300 p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <div>
                    <h2 class="text-base font-bold text-[#0f172a]">Sebaran Tracer Study Alumni</h2>
                    <p class="text-xs text-[#64748b] mt-0.5">Status karir alumni lulus terkini.</p>
                </div>
                <x-ui.badge variant="default">{{ $graduatedCount }} Alumni</x-ui.badge>
            </div>
            <div class="space-y-3">
                @foreach ($tracerRows as $idx => $row)
                    @php $pct = (int) round(($row['count'] / $tracerTotal) * 100); @endphp
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-[#0f172a]">{{ $row['label'] }}</span>
                            <span class="text-[#64748b] tabular-nums">{{ $row['count'] }} ({{ $pct }}%)</span>
                        </div>
                        <div class="h-1.5 w-full bg-slate-100 overflow-hidden">
                            <div class="h-full {{ $idx === 0 ? 'bg-[#16a34a]' : ($idx === 1 ? 'bg-[#0084f4]' : 'bg-slate-400') }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-3 bg-white border border-slate-300 divide-y divide-slate-300 flex flex-col">
            <div class="flex-1 p-5 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#64748b]">Alumni Lulus</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-0.5">{{ $graduatedCount }}</p>
                </div>
                <span class="h-9 w-9 border border-slate-300 bg-[#fafbfc] text-[#0f172a] flex items-center justify-center shrink-0">
                    <i data-lucide="graduation-cap" class="h-4 w-4"></i>
                </span>
            </div>

            <div class="flex-1 p-5 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#64748b]">Siswa Aktif</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-0.5">{{ $activeStudentsCount }}</p>
                </div>
                <span class="h-9 w-9 border border-slate-300 bg-[#fafbfc] text-[#0084f4] flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="h-4 w-4"></i>
                </span>
            </div>

            <div class="flex-1 p-5 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#64748b]">Jurusan Aktif</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-0.5">{{ $majorsCount }}</p>
                </div>
                <span class="h-9 w-9 border border-slate-300 bg-[#fafbfc] text-[#16a34a] flex items-center justify-center shrink-0">
                    <i data-lucide="building-2" class="h-4 w-4"></i>
                </span>
            </div>
        </div>

        <div class="lg:col-span-4 bg-white border border-slate-300 p-6 space-y-3">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h2 class="text-sm font-bold text-[#0f172a]">Log Aktivitas Audit Terbaru</h2>
                <span class="text-[11px] text-[#64748b]">{{ $recentAuditLogs->count() }} terakhir</span>
            </div>
            <div class="divide-y divide-slate-200">
                @forelse ($recentAuditLogs->take(4) as $log)
                    <div class="py-2.5 first:pt-0 last:pb-0 space-y-0.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold text-[#0f172a] truncate">{{ $log->action }}</span>
                            <x-ui.badge variant="outline">{{ $log->created_at?->format('d M H:i') }}</x-ui.badge>
                        </div>
                        <p class="text-[11px] text-[#64748b]">
                            {{ $log->actor?->name ?? 'Sistem' }}
                            @if ($log->subject_type) &middot; {{ class_basename($log->subject_type) }} #{{ $log->subject_id }} @endif
                        </p>
                    </div>
                @empty
                    <p class="text-xs text-[#64748b] py-2">Belum ada catatan aktivitas audit.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Row 3 (2 Col): Ringkasan Konten Sekolah + Akses Cepat Modul --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-white border border-slate-300">
            <div class="px-6 py-4 border-b border-slate-300 bg-[#fafbfc]">
                <h2 class="text-sm font-bold text-[#0f172a]">Ringkasan Konten Sekolah</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-300">
                <div class="p-5">
                    <p class="text-xs text-[#64748b]">Karya Disetujui</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-1">{{ $approvedWorksCount }}</p>
                </div>
                <div class="p-5">
                    <p class="text-xs text-[#64748b]">Sertifikat Terverifikasi</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-1">{{ $verifiedCertificatesCount }}</p>
                </div>
                <div class="p-5">
                    <p class="text-xs text-[#64748b]">Pengumuman Terbit</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-1">{{ $publishedAnnouncementsCount }}</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white border border-slate-300">
            <div class="px-6 py-4 border-b border-slate-300 bg-[#fafbfc]">
                <h2 class="text-sm font-bold text-[#0f172a]">Akses Cepat Modul TU</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-300">
                <a href="{{ route('admin.announcements.index') }}" class="p-5 flex items-center gap-2 text-xs font-semibold text-[#0f172a] hover:bg-[#fafbfc] hover:text-[#0084f4] transition">
                    <i data-lucide="megaphone" class="h-3.5 w-3.5"></i>
                    <span>Pengumuman</span>
                </a>
                <a href="{{ route('admin.majors.index') }}" class="p-5 flex items-center gap-2 text-xs font-semibold text-[#0f172a] hover:bg-[#fafbfc] hover:text-[#0084f4] transition">
                    <i data-lucide="building-2" class="h-3.5 w-3.5"></i>
                    <span>Jurusan</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="p-5 flex items-center gap-2 text-xs font-semibold text-[#0f172a] hover:bg-[#fafbfc] hover:text-[#0084f4] transition">
                    <i data-lucide="users" class="h-3.5 w-3.5"></i>
                    <span>Pengguna</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

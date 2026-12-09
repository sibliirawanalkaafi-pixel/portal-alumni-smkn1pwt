@extends('layouts.dashboard')

@section('title', 'Portal Siswa & Alumni â€” SMK Negeri 1 Purwokerto')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('portal.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('portal.portfolios.create')" variant="primary" size="md" data-motion-press>
        <i data-lucide="plus" class="h-3.5 w-3.5"></i>
        <span>Tambah Karya</span>
    </x-ui.button>
@endsection

@section('content')
@php
    $seoSteps = [
        ['label' => 'Visibilitas profil diatur ke Publik', 'ok' => $seoChecklist['public_visibility']],
        ['label' => 'Persetujuan publikasi wali / UU PDP aktif', 'ok' => $seoChecklist['guardian_consent']],
        ['label' => "Narasi bio minimal 100 kata ({$seoChecklist['bio_words']} kata)", 'ok' => $seoChecklist['bio_ok']],
        ['label' => 'Minimal 1 karya disetujui guru (>= 120 kata)', 'ok' => $seoChecklist['quality_work_ok']],
        ['label' => 'Endorsement guru atau sertifikat terverifikasi', 'ok' => $seoChecklist['endorsement_or_cert_ok']],
    ];
    $completedSeoCount = collect($seoSteps)->where('ok', true)->count();
    $seoPercent = (int) round(($completedSeoCount / 5) * 100);
@endphp

<div class="space-y-6">
    {{-- Row 1: 8 Col Greeting + SEO Progress + 2 Quick Tiles | 4 Col 7-Day Calendar --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <x-ui.card variant="default" padding="md" class="lg:col-span-8 flex flex-col justify-between gap-5">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-ui.badge variant="accent">Portal {{ $profile->lifecycle_status->label() }}</x-ui.badge>
                        <span class="text-xs text-[#64748b]">{{ $profile->major->name }} ({{ $profile->cohort_year }})</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0f172a] mt-2">
                        Halo, {{ $user->name }}
                    </h1>
                    <p class="text-xs text-[#64748b] mt-1">
                        Tingkat: <strong class="text-[#0f172a]">{{ $profile->current_grade }}</strong>
                        &middot; Karir: <strong class="text-[#0f172a]">{{ $profile->career_status->label() }}</strong>
                    </p>
                </div>

                @if ($profile->visibility->value !== 'private')
                    <x-ui.button :href="url('/alumni/'.$profile->public_slug)" variant="outline" size="sm">
                        <span>Pratinjau Profil Publik</span>
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                    </x-ui.button>
                @endif
            </div>

            {{-- Inline Progres Gate SEO --}}
            <div class="rounded-none bg-[#fafbfc] border border-slate-300 p-4 space-y-2.5">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-[#0f172a]">Progres Publikasi SEO &amp; UU PDP</span>
                    <span class="font-bold text-[#0f172a] tabular-nums">{{ $completedSeoCount }}/5 Syarat ({{ $seoPercent }}%)</span>
                </div>
                <div class="grid grid-cols-5 gap-1.5">
                    @foreach ($seoSteps as $step)
                        <div class="h-2 rounded-full {{ $step['ok'] ? 'bg-[#0f172a]' : 'bg-slate-200' }}"></div>
                    @endforeach
                </div>
            </div>

            {{-- 2 Quick Tiles --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('portal.profile.edit') }}"
                    class="rounded-none bg-[#faf9f6] border border-slate-300 hover:border-[#0f172a] p-4 flex items-center justify-between gap-3 transition">
                    <div>
                        <p class="text-xs font-bold text-[#0f172a]">Edit Profil &amp; Privasi</p>
                        <p class="text-[11px] text-[#64748b] mt-0.5">Atur bio, status karir &amp; izin UU PDP</p>
                    </div>
                    <span class="h-8 w-8 rounded-full bg-[#0f172a] text-white flex items-center justify-center shrink-0">
                        <i data-lucide="settings" class="h-3.5 w-3.5"></i>
                    </span>
                </a>
                <a href="{{ route('portal.portfolios.create') }}"
                    class="rounded-none bg-[#faf9f6] border border-slate-300 hover:border-[#0f172a] p-4 flex items-center justify-between gap-3 transition">
                    <div>
                        <p class="text-xs font-bold text-[#0f172a]">Tambah Karya Baru</p>
                        <p class="text-[11px] text-[#64748b] mt-0.5">Catat proyek, PKL, UKK atau karya mandiri</p>
                    </div>
                    <span class="h-8 w-8 rounded-full bg-[#0084f4] text-[#0f172a] flex items-center justify-center shrink-0">
                        <i data-lucide="plus" class="h-4 w-4"></i>
                    </span>
                </a>
            </div>
        </x-ui.card>

        <div class="lg:col-span-4">
            @include('layouts.partials.quest-calendar', ['announcements' => $announcements])
        </div>
    </div>

    {{-- Row 2 (5 / 3 / 4): Featured Card Kelulusan | 3 Stacked Metric Tiles | Tasks Board --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        {{-- 5 Col Featured Card: Status Kelulusan & SKL (STRICT GATE) --}}
        <x-ui.card variant="default" padding="md" class="lg:col-span-5 flex flex-col justify-between gap-5">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <x-ui.badge variant="secondary">Status Kelulusan &amp; SKL</x-ui.badge>
                    <i data-lucide="file-check-2" class="h-4 w-4 text-[#64748b]"></i>
                </div>

                @if ($graduationSummary['is_published'])
                    <h2 class="text-xl font-bold text-[#0f172a] leading-snug">
                        Pengumuman Kelulusan {{ $graduationSummary['graduation_year'] }} Telah Dibuka
                    </h2>
                    <p class="text-xs text-[#64748b] leading-relaxed">
                        Status resmi Anda tercatat sebagai <strong class="text-[#0f172a]">{{ $graduationSummary['status_label'] }}</strong>.
                        @if ($graduationSummary['can_download_skl'])
                            Anda dapat mengunduh SKL PDF ber-QR resmi melalui gerbang verifikasi NISN &amp; PIN.
                        @endif
                    </p>
                @else
                    <h2 class="text-xl font-bold text-[#0f172a] leading-snug">Pengumuman Kelulusan Belum Dibuka</h2>
                    <p class="text-xs text-[#64748b] leading-relaxed">
                        @if ($graduationSummary['has_record'] && $graduationSummary['published_at'])
                            Data kelulusan telah dijadwalkan untuk rilis pada {{ $graduationSummary['published_at']->format('d M Y, H:i') }} WIB. Silakan pantau pengumuman resmi Tata Usaha.
                        @else
                            Tata Usaha belum membuka rilis hasil kelulusan. Fokus lengkapi portofolio karya dan sertifikat Anda terlebih dahulu.
                        @endif
                    </p>
                @endif
            </div>

            <div class="pt-3 border-t border-slate-300 flex items-center justify-between gap-3">
                @if ($graduationSummary['is_published'])
                    <x-ui.button :href="route('cek-kelulusan.show')" variant="primary" size="md" data-motion-press>
                        <i data-lucide="file-check-2" class="h-3.5 w-3.5"></i>
                        <span>Cek &amp; Unduh SKL Digital</span>
                    </x-ui.button>
                @else
                    <x-ui.badge variant="outline" class="px-3 py-1 text-xs">
                        Menunggu Jadwal Rilis TU
                    </x-ui.badge>
                @endif
                <span class="text-[11px] text-[#64748b]">Gate NISN &amp; PIN</span>
            </div>
        </x-ui.card>

        {{-- 3 Col Stacked Metric Tiles --}}
        <div class="lg:col-span-3 flex flex-col gap-3">
            <div class="flex-1 rounded-none bg-white border border-slate-300 p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#64748b]">Karya Disetujui</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-0.5">{{ $workStats['approved'] }}</p>
                </div>
                <span class="h-10 w-10 rounded-full bg-[#0f172a] text-white flex items-center justify-center shrink-0">
                    <i data-lucide="check" class="h-4 w-4"></i>
                </span>
            </div>

            <div class="flex-1 rounded-none bg-white border border-slate-300 p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#64748b]">Menunggu / Revisi</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-0.5">{{ $workStats['submitted'] + $workStats['revision_needed'] }}</p>
                </div>
                <span class="h-10 w-10 rounded-full bg-[#fafbfc] text-[#0f172a] flex items-center justify-center shrink-0">
                    <i data-lucide="book-open" class="h-4 w-4"></i>
                </span>
            </div>

            <div class="flex-1 rounded-none bg-white border border-slate-300 p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#64748b]">Sertifikat Terverifikasi</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-0.5">{{ $certStats['verified'] }}</p>
                </div>
                <span class="h-10 w-10 rounded-full bg-[#fafbfc] text-[#0f172a] flex items-center justify-center shrink-0">
                    <i data-lucide="award" class="h-4 w-4"></i>
                </span>
            </div>
        </div>

        {{-- 4 Col Tasks Board: Kelengkapan Publikasi --}}
        <x-ui.card variant="default" padding="md" class="lg:col-span-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#0f172a]">Kelengkapan Publikasi</h2>
                <x-ui.badge variant="{{ $profile->seo_indexable ? 'accent' : 'secondary' }}">
                    {{ $profile->seo_indexable ? 'SEO Ready' : "{$completedSeoCount}/5" }}
                </x-ui.badge>
            </div>
            <div class="space-y-2">
                @foreach ($seoSteps as $step)
                    <div class="rounded-none bg-[#fafbfc] px-3 py-2 flex items-center justify-between gap-2 text-xs">
                        <span class="text-[#0f172a] {{ $step['ok'] ? 'font-semibold' : '' }}">{{ $step['label'] }}</span>
                        <x-ui.badge :variant="$step['ok'] ? 'accent' : 'outline'">
                            {{ $step['ok'] ? 'Selesai' : 'Belum' }}
                        </x-ui.badge>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>

    {{-- Row 3 (2 Col): Karya Terbaru & Pengumuman Sekolah --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <x-ui.card variant="default" padding="md" class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-[#0f172a]">Karya Terbaru Anda</h2>
                <a href="{{ route('portal.portfolios.index') }}" class="text-xs font-semibold text-[#0f172a] hover:underline">Kelola semua</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentWorks as $work)
                    <div class="rounded-none bg-[#faf9f6] border border-slate-300 p-4 space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-sm font-bold text-[#0f172a]">{{ $work->title }}</p>
                            @if ($work->approval_status->value === 'approved')
                                <span class="px-2.5 py-0.5 rounded-full bg-[#0f172a] text-white text-[11px] font-semibold">100% Disetujui</span>
                            @else
                                <x-ui.badge variant="accent">{{ $work->approval_status->label() }}</x-ui.badge>
                            @endif
                        </div>
                        <p class="text-xs text-[#64748b]">{{ $work->category->label() }} &middot; {{ $work->combinedNarrativeWordCount() }} kata</p>
                        @if ($work->teacher_endorsement_note)
                            <p class="text-xs text-[#0f172a] bg-[#fafbfc] rounded-none px-3 py-2">
                                <strong>Catatan Guru:</strong> {{ $work->teacher_endorsement_note }}
                            </p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-[#64748b]">Belum ada karya di logbook Anda. Mulai catat proyek atau PKL Anda.</p>
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card variant="default" padding="md" class="lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-[#0f172a]">Pengumuman Sekolah</h2>
                <a href="{{ route('public.pengumuman.index') }}" class="text-xs font-semibold text-[#0f172a] hover:underline">Arsip</a>
            </div>
            <div class="space-y-3">
                @forelse ($announcements as $item)
                    <a href="{{ route('public.pengumuman.show', $item->slug) }}"
                        class="block rounded-none bg-[#faf9f6] border border-slate-300 hover:border-[#0f172a] p-4 space-y-1 transition">
                        <div class="flex items-center gap-2 text-[11px] font-semibold">
                            <x-ui.badge variant="secondary">{{ $item->category->label() }}</x-ui.badge>
                            <span class="text-[#64748b] font-normal">{{ $item->published_at?->format('d M Y') }}</span>
                        </div>
                        <p class="text-xs font-bold text-[#0f172a]">{{ $item->title }}</p>
                        <p class="text-[11px] text-[#64748b] line-clamp-2">{{ $item->summary }}</p>
                    </a>
                @empty
                    <p class="text-sm text-[#64748b]">Belum ada pengumuman sekolah.</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>
</div>
@endsection

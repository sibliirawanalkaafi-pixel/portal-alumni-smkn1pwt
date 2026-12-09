@extends('layouts.dashboard')

@section('title', 'Panel Guru Produktif â€” SMK Negeri 1 Purwokerto')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('teacher.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('public.karya.index')" variant="primary" size="md" data-motion-press>
        <i data-lucide="book-open" class="h-3.5 w-3.5"></i>
        <span>Galeri Publik</span>
    </x-ui.button>
@endsection

@section('content')
@php
    $topPending = $portfolios->first();
@endphp

<div class="space-y-6">
    {{-- Row 1: 8 Col Greeting + Filter | 4 Col 7-Day Calendar --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <x-ui.card variant="default" padding="md" class="lg:col-span-8 flex flex-col justify-between gap-4">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-ui.badge variant="accent">Guru Produktif</x-ui.badge>
                        @foreach ($majors as $major)
                            <x-ui.badge variant="secondary">{{ $major->code }} &mdash; {{ $major->name }}</x-ui.badge>
                        @endforeach
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0f172a] mt-2">
                        Halo, {{ $teacher->name }}
                    </h1>
                    <p class="text-xs text-[#64748b] mt-1">
                        Review karya siswa dan verifikasi sertifikat kompetensi khusus jurusan binaan Anda ({{ $majors->pluck('code')->implode(', ') ?: 'Belum ditetapkan' }}).
                    </p>
                </div>
            </div>

            {{-- Filter Cepat --}}
            <form method="GET" action="{{ route('teacher.dashboard') }}" class="rounded-none bg-[#fafbfc] border border-slate-300 p-3 grid grid-cols-1 sm:grid-cols-4 gap-2.5 text-xs">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul karya, sertifikat, atau siswa..."
                    aria-label="Cari review"
                    class="sm:col-span-2 rounded-none bg-white border border-slate-300 px-4 py-2 text-[#0f172a] placeholder:text-[#64748b] focus:border-[#0084f4] focus:outline-none">
                <x-ui.select name="status" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <option value="submitted" @selected(request('status') === 'submitted')>Menunggu Review (Karya)</option>
                    <option value="revision_needed" @selected(request('status') === 'revision_needed')>Perlu Revisi (Karya)</option>
                    <option value="approved" @selected(request('status') === 'approved')>Disetujui (Karya)</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending (Sertifikat)</option>
                    <option value="verified" @selected(request('status') === 'verified')>Terverifikasi (Sertifikat)</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                </x-ui.select>
                <div class="flex gap-1.5">
                    <x-ui.button type="submit" variant="primary" size="md" class="flex-1">Filter</x-ui.button>
                    @if (request()->filled('q') || request()->filled('status'))
                        <x-ui.button :href="route('teacher.dashboard')" variant="outline" size="md">Reset</x-ui.button>
                    @endif
                </div>
            </form>
        </x-ui.card>

        <div class="lg:col-span-4">
            @include('layouts.partials.quest-calendar', ['announcements' => $announcements])
        </div>
    </div>

    {{-- Row 2 (5 / 3 / 4): Featured Karya Teratas | 3 Stacked Metric Tiles | Antrean Review Karya --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <x-ui.card variant="default" padding="md" class="lg:col-span-5 flex flex-col justify-between gap-5">
            @if ($topPending)
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <x-ui.badge variant="accent">{{ $topPending->approval_status->label() }}</x-ui.badge>
                        <span class="text-xs font-semibold text-[#64748b]">{{ $topPending->studentProfile->major->code }}</span>
                    </div>
                    <h2 class="text-xl font-bold text-[#0f172a] leading-snug">{{ $topPending->title }}</h2>
                    <p class="text-xs text-[#64748b]">
                        Karya oleh <strong class="text-[#0f172a]">{{ $topPending->studentProfile->user->name }}</strong>
                        &middot; {{ $topPending->combinedNarrativeWordCount() }} kata studi kasus
                    </p>
                    <p class="text-xs text-[#64748b] line-clamp-3">{{ $topPending->problem_statement }}</p>
                </div>
                <div class="pt-3 border-t border-slate-300 flex items-center justify-between">
                    <x-ui.button :href="route('teacher.portfolios.show', $topPending)" variant="primary" size="md" data-motion-press>
                        <span>Periksa &amp; Beri Endorsement</span>
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </x-ui.button>
                </div>
            @else
                <div class="space-y-2">
                    <x-ui.badge variant="secondary">Antrean Bersih</x-ui.badge>
                    <h2 class="text-xl font-bold text-[#0f172a]">Semua Karya Sudah Tertinjau</h2>
                    <p class="text-xs text-[#64748b]">Belum ada karya baru yang sesuai filter pada jurusan binaan Anda.</p>
                </div>
            @endif
        </x-ui.card>

        <div class="lg:col-span-3 flex flex-col gap-3">
            <div class="flex-1 rounded-none bg-white border border-slate-300 p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#64748b]">Menunggu Review</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-0.5">{{ $metrics['pending_portfolios'] }}</p>
                </div>
                <span class="h-10 w-10 rounded-full bg-[#0f172a] text-white flex items-center justify-center shrink-0">
                    <i data-lucide="file-check-2" class="h-4 w-4"></i>
                </span>
            </div>

            <div class="flex-1 rounded-none bg-white border border-slate-300 p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#64748b]">Perlu Revisi</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-0.5">{{ $metrics['revision_portfolios'] }}</p>
                </div>
                <span class="h-10 w-10 rounded-full bg-[#fafbfc] text-[#0f172a] flex items-center justify-center shrink-0">
                    <i data-lucide="pencil" class="h-4 w-4"></i>
                </span>
            </div>

            <div class="flex-1 rounded-none bg-white border border-slate-300 p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-medium text-[#64748b]">Sertifikat Pending</p>
                    <p class="text-2xl font-bold text-[#0f172a] tabular-nums mt-0.5">{{ $metrics['pending_certificates'] }}</p>
                </div>
                <span class="h-10 w-10 rounded-full bg-[#fafbfc] text-[#0f172a] flex items-center justify-center shrink-0">
                    <i data-lucide="award" class="h-4 w-4"></i>
                </span>
            </div>
        </div>

        <x-ui.card variant="default" padding="md" class="lg:col-span-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#0f172a]">Antrean Review Karya Siswa</h2>
                <x-ui.badge variant="secondary">{{ $portfolios->count() }}</x-ui.badge>
            </div>
            <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                @forelse ($portfolios as $portfolio)
                    <a href="{{ route('teacher.portfolios.show', $portfolio) }}"
                        class="block rounded-none bg-[#fafbfc] hover:bg-slate-200/60 px-3.5 py-2.5 space-y-1 transition">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-bold text-[#0f172a] truncate">{{ $portfolio->title }}</p>
                            <x-ui.badge :variant="$portfolio->approval_status->value === 'submitted' ? 'accent' : 'outline'">
                                {{ $portfolio->approval_status->label() }}
                            </x-ui.badge>
                        </div>
                        <p class="text-[11px] text-[#64748b]">
                            {{ $portfolio->studentProfile->user->name }} ({{ $portfolio->studentProfile->major->code }})
                        </p>
                    </a>
                @empty
                    <p class="text-xs text-[#64748b]">Belum ada karya siswa yang sesuai filter pada jurusan binaan Anda.</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>

    {{-- Row 3: Verifikasi Sertifikat + Ringkasan Karya Disetujui --}}
    <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <x-ui.card variant="default" padding="md" class="lg:col-span-9 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-[#0f172a]">Verifikasi Sertifikat Siswa</h2>
                <span class="text-xs text-[#64748b]">{{ $certificates->count() }} dokumen</span>
            </div>
            <div class="divide-y divide-[slate-300]">
                @forelse ($certificates as $cert)
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <p class="font-semibold text-sm text-[#0f172a]">{{ $cert->title }} &mdash; {{ $cert->issuer_name }}</p>
                            <p class="text-xs text-[#64748b] mt-0.5">
                                {{ $cert->studentProfile->user->name }} ({{ $cert->studentProfile->major->code }}) &middot;
                                Status: <strong class="text-[#0f172a]">{{ $cert->verification_status->label() }}</strong>
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($cert->document_path)
                                <x-ui.button :href="route('teacher.certificates.download', $cert)" variant="outline" size="sm">
                                    Lihat Dokumen
                                </x-ui.button>
                            @endif
                            <form method="POST" action="{{ route('teacher.certificates.verify', $cert) }}" class="inline-flex gap-1.5">
                                @csrf
                                <x-ui.button type="submit" name="decision" value="verified" variant="primary" size="sm">
                                    <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                    <span>Verifikasi</span>
                                </x-ui.button>
                                <x-ui.button type="submit" name="decision" value="rejected" variant="outline" size="sm">
                                    Tolak
                                </x-ui.button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-[#64748b] py-4">Belum ada sertifikat yang sesuai filter untuk diverifikasi.</p>
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card variant="ice" padding="md" class="lg:col-span-3 flex flex-col justify-between gap-4">
            <div class="space-y-2">
                <x-ui.badge variant="outline">Rekap Jurusan</x-ui.badge>
                <p class="text-3xl font-bold text-[#0f172a] tabular-nums">{{ $metrics['approved_portfolios'] }}</p>
                <p class="text-xs font-semibold text-[#0f172a]">Karya Disetujui</p>
                <p class="text-xs text-[#64748b]">Karya yang sudah disetujui dan siap masuk direktori portofolio sekolah.</p>
            </div>
            <x-ui.button :href="route('public.karya.index')" variant="outline" size="sm">
                Buka Etalase Karya
            </x-ui.button>
        </x-ui.card>
    </div>
</div>
@endsection

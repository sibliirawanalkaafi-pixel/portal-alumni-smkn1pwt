@extends('layouts.app')

@section('title', 'Portal Kelulusan, Logbook Karya & Direktori Alumni SMK')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="Portal resmi cek kelulusan SKL digital, verifikasi kredensial HRD, logbook karya siswa, dan direktori alumni terverifikasi SMK Negeri 1 Nusantara.">
    <link rel="canonical" href="{{ url('/') }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('hero_header')
<div class="bg-white p-2 sm:p-4">
    <section class="relative rounded-[28px] sm:rounded-[34px] hero-sky-backdrop overflow-hidden shadow-sm border border-sky-200/60">
        {{-- Top Floating Navbar inside Hero (1:1 Reference Layout) --}}
        <header class="relative z-20 max-w-6xl mx-auto px-4 sm:px-8 pt-5 pb-3 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2 text-white font-bold tracking-tight text-base">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-white text-slate-900 shadow-xs relative overflow-hidden">
                    <span class="absolute inset-x-0 top-0 h-1 tri-accent-bar"></span>
                    <span class="text-[10px] font-extrabold mt-0.5">S1</span>
                </span>
                <span>SMK Alumni<sup class="text-amber-300 text-[10px] ml-0.5">&bull;</sup></span>
            </a>

            <nav class="hidden md:flex items-center gap-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 px-2 py-1 text-xs font-medium text-white/95">
                <a href="{{ route('public.alumni.index') }}" class="px-3.5 py-1.5 rounded-full hover:bg-white/20 transition">Direktori</a>
                <a href="#jurusan" class="px-3.5 py-1.5 rounded-full hover:bg-white/20 transition">Jurusan</a>
                <a href="{{ route('cek-kelulusan.show') }}" class="px-3.5 py-1.5 rounded-full hover:bg-white/20 transition">Cek Kelulusan</a>
                <a href="#keunggulan" class="px-3.5 py-1.5 rounded-full hover:bg-white/20 transition">Cara Kerja</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    @php $user = auth()->user(); @endphp
                    <a href="{{ $user->isAdmin() ? route('admin.dashboard') : ($user->isTeacher() ? route('teacher.dashboard') : route('portal.dashboard')) }}"
                        class="inline-flex items-center gap-2 rounded-full bg-white hover:bg-slate-50 text-slate-900 pl-4 pr-1.5 py-1.5 text-xs font-semibold shadow-sm transition">
                        <span>Portal Saya</span>
                        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-white text-[11px]">&rarr;</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-white hover:bg-slate-50 text-slate-900 pl-4 pr-1.5 py-1.5 text-xs font-semibold shadow-sm transition">
                        <span>Masuk Portal</span>
                        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-amber-400 text-slate-950 font-bold text-xs">+</span>
                    </a>
                @endauth
            </div>
        </header>

        {{-- Centered Hero Display Headline & Dual Pill CTAs --}}
        <div class="relative z-20 max-w-4xl mx-auto px-4 sm:px-6 pt-10 sm:pt-14 text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold tracking-tight text-white leading-[1.06] drop-shadow-xs">
                Karya siswa.<br>
                Lulusan siap kerja.
            </h1>
            <p class="mt-4 text-sm sm:text-[15px] text-white/90 max-w-md mx-auto leading-relaxed">
                Logbook proyek tervalidasi guru, SKL digital ber-QR anti-pemalsuan, dan direktori alumni terverifikasi.
            </p>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('cek-kelulusan.show') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-slate-950 hover:bg-red-600 text-white px-5 py-2.5 text-xs font-semibold shadow-lg transition">
                    <span>Cek Kelulusan</span>
                    <span class="text-amber-400">&#10022;</span>
                </a>
                <a href="{{ route('public.alumni.index') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/35 text-white px-5 py-2.5 text-xs font-semibold transition">
                    <span>Jelajahi Alumni</span>
                    <span class="inline-flex h-4 w-4 items-center justify-center rounded-full border border-white/60 text-[9px]">&#9654;</span>
                </a>
            </div>
        </div>

        {{-- 3 Tilted Floating UI Preview Cards (1:1 Slicing) --}}
        <div class="relative z-20 max-w-3xl mx-auto px-4 sm:px-6 pt-10 sm:pt-12 pb-12 sm:pb-14">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                {{-- Left Tilted Card (Red + Blue Accent) --}}
                <div class="hidden md:block bg-white/95 backdrop-blur rounded-2xl p-4 shadow-[0_20px_45px_-12px_rgba(15,23,42,0.28)] border border-white transform -rotate-6 translate-y-2">
                    <div class="flex items-center justify-between text-[10px] text-slate-400">
                        <span class="font-semibold text-slate-500">Direktori Publik</span>
                        <span class="px-2 py-0.5 rounded-full bg-red-50 text-red-600 font-bold">&bull; Terverifikasi</span>
                    </div>
                    <p class="mt-3 text-[11px] text-slate-500">Talenta Terkurasi</p>
                    <p class="text-xl font-extrabold text-slate-900 tracking-tight">+{{ max($featuredAlumni->count(), 1) }} Alumni</p>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[10px]">
                        <span class="inline-flex items-center gap-1 font-semibold text-slate-700">
                            <span class="h-2 w-2 rounded-full bg-red-600"></span>
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                            <span>UU PDP Aman</span>
                        </span>
                        <span class="text-blue-600 font-bold">SEO Ready</span>
                    </div>
                </div>

                {{-- Center Front Card (Mini Cek Kelulusan Widget) --}}
                <div class="bg-white rounded-2xl p-4 shadow-[0_25px_50px_-12px_rgba(15,23,42,0.32)] border border-slate-100 relative z-10">
                    <div class="flex items-center justify-between text-[10px] text-slate-400 mb-2">
                        <span class="font-semibold text-slate-600">Gate Kelulusan &amp; SKL</span>
                        <span class="h-2 w-6 rounded-full tri-accent-bar"></span>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-2.5 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] text-slate-400">Identitas Siswa</p>
                            <p class="text-sm font-bold text-slate-900">NISN + PIN 6-Digit</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 text-[10px] font-bold">RPL / TKJ</span>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-2.5 mt-2 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] text-slate-400">Dokumen Resmi</p>
                            <p class="text-sm font-bold text-slate-900">SKL PDF + QR</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">SHA-256</span>
                    </div>
                    <a href="{{ route('cek-kelulusan.show') }}"
                        class="mt-3 block w-full text-center rounded-full bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-semibold py-2 transition">
                        Periksa Status Lulus &rarr;
                    </a>
                </div>

                {{-- Right Tilted Card (Yellow + Blue + Red Sparkline) --}}
                <div class="hidden md:block bg-white/95 backdrop-blur rounded-2xl p-4 shadow-[0_20px_45px_-12px_rgba(15,23,42,0.28)] border border-white transform rotate-6 translate-y-2">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="text-slate-500 font-semibold">Logbook Karya</span>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">Endorsed</span>
                    </div>
                    <p class="mt-2 text-xl font-extrabold text-slate-900 tracking-tight">100% SSR</p>
                    <svg viewBox="0 0 180 48" class="w-full h-11 mt-1" fill="none">
                        <path d="M4 40 C 32 36, 46 28, 72 30 C 98 32, 114 14, 140 16 C 156 17, 166 8, 176 6"
                            stroke="#2563EB" stroke-width="2.5" stroke-linecap="round" />
                        <path d="M4 44 C 40 42, 70 36, 108 26 C 134 20, 155 18, 176 12"
                            stroke="#F59E0B" stroke-width="1.8" stroke-linecap="round" stroke-dasharray="3 3" />
                        <circle cx="176" cy="6" r="3.5" fill="#DC2626" />
                    </svg>
                    <div class="mt-1 flex items-center justify-between text-[10px] text-slate-500">
                        <span>XI &bull; XII &bull; Alumni</span>
                        <span class="font-semibold text-red-600">Immutable</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('content')
{{-- Section 2: Major / Partner Strip (5 spaced horizontal items matching reference) --}}
<section id="jurusan" class="border-b border-slate-100 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-wrap items-center justify-center sm:justify-between gap-6 text-slate-400">
            @foreach ($majors as $major)
                <a href="{{ route('public.jurusan.show', $major->slug) }}"
                    class="group inline-flex items-center gap-2 text-sm font-bold tracking-tight text-slate-400 hover:text-slate-900 transition">
                    <span class="h-2 w-2 rounded-full {{ $loop->index % 3 === 0 ? 'bg-red-500' : ($loop->index % 3 === 1 ? 'bg-amber-400' : 'bg-blue-600') }}"></span>
                    <span>{{ $major->code }}</span>
                    <span class="text-xs font-medium text-slate-400 group-hover:text-blue-600">({{ $major->student_profiles_count }})</span>
                </a>
            @endforeach
            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-slate-400">
                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                <span>LSP P1 &bull; BNSP</span>
            </span>
        </div>
    </div>
</section>

{{-- Section 3: Centered Two-Tone Statement + 3 Bento Feature Cards (1:1 Slicing) --}}
<section id="keunggulan" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
    <div class="text-center max-w-2xl mx-auto">
        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 leading-tight">
            Portofolio bergerak<br>
            secepat <span class="text-blue-600">karier lulusan.</span>
        </h2>
        <p class="mt-3 text-sm text-slate-500 leading-relaxed">
            Dari proyek kelas XI hingga verifikasi kredensial HRD instan. Satu portal terpadu yang menjaga integritas data sekolah dan privasi alumni.
        </p>
    </div>

    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-7">
        {{-- Bento Card 1 (Blue Accent) --}}
        <div class="flex flex-col">
            <div class="h-56 rounded-2xl bg-slate-100/80 border border-slate-200/70 p-5 flex items-center justify-center overflow-hidden">
                <div class="w-full max-w-[230px] bg-white rounded-xl shadow-md border border-slate-200/80 p-3.5 transform -rotate-2">
                    <div class="flex items-center justify-between text-[10px] text-slate-400 mb-2">
                        <span>Logbook Siswa</span>
                        <span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-bold">XI &rarr; XII</span>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-2 text-xs font-bold text-slate-900">Sistem Inventaris Lab</div>
                    <div class="mt-2 rounded-lg bg-blue-50/70 border border-blue-100 p-2 flex items-center justify-between">
                        <span class="text-[10px] font-semibold text-blue-800">Disetujui Guru</span>
                        <span class="text-[10px] font-bold text-blue-600">&check; Endorsed</span>
                    </div>
                    <div class="mt-2.5 rounded-full bg-blue-600 text-white text-center text-[10px] font-semibold py-1.5">
                        Siap Publikasi SEO
                    </div>
                </div>
            </div>
            <h3 class="mt-5 text-base font-bold text-slate-900">Logbook tervalidasi guru.</h3>
            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed flex-1">
                Karya proyek, PKL, dan UKK dinilai langsung oleh Guru Produktif sesuai kompetensi keahlian masing-masing.
            </p>
            <a href="{{ route('public.alumni.index') }}" class="mt-4 inline-block text-xs font-bold text-slate-900 hover:text-blue-600 underline underline-offset-4">
                Lihat Direktori Alumni
            </a>
        </div>

        {{-- Bento Card 2 (Yellow/Amber Accent) --}}
        <div class="flex flex-col">
            <div class="h-56 rounded-2xl bg-slate-100/80 border border-slate-200/70 p-5 flex flex-col items-center justify-center gap-2.5 overflow-hidden">
                <div class="w-full max-w-[240px] bg-white rounded-xl shadow-md border border-amber-200 p-2.5 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="h-6 w-6 rounded-full bg-amber-400 text-slate-950 flex items-center justify-center text-xs font-bold">&check;</span>
                        <div>
                            <p class="text-[11px] font-bold text-slate-900">SKL &amp; Sertifikat Terbit</p>
                            <p class="text-[9px] text-slate-500">Terkunci Permanen SHA-256</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold text-amber-700">Valid</span>
                </div>
                <div class="w-full max-w-[220px] bg-white rounded-xl shadow-sm border border-slate-200/80 p-3 transform rotate-2">
                    <p class="text-[10px] text-slate-400">Nomor Kredensial</p>
                    <p class="text-sm font-extrabold text-slate-900 mt-0.5">BNSP &bull; LSP P1</p>
                    <div class="mt-2 flex items-center justify-between text-[10px]">
                        <span class="text-slate-500">Scan Privat Aman</span>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-semibold">QR PDF</span>
                    </div>
                </div>
            </div>
            <h3 class="mt-5 text-base font-bold text-slate-900">SKL Digital &amp; Brankas Sertifikat.</h3>
            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed flex-1">
                Siswa mengunduh SKL PDF resmi dengan QR Code via gate NISN + PIN 6-digit tanpa memaparkan data pribadi.
            </p>
            <a href="{{ route('cek-kelulusan.show') }}" class="mt-4 inline-block text-xs font-bold text-slate-900 hover:text-amber-600 underline underline-offset-4">
                Cek Kelulusan Sekarang
            </a>
        </div>

        {{-- Bento Card 3 (Red Accent) --}}
        <div class="flex flex-col">
            <div class="h-56 rounded-2xl bg-slate-100/80 border border-slate-200/70 p-5 flex items-center justify-center overflow-hidden">
                <div class="w-full max-w-[230px] bg-white rounded-xl shadow-md border border-slate-200/80 p-3.5 transform -rotate-2">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="font-semibold text-slate-500">Verifikasi HRD</span>
                        <span class="px-2 py-0.5 rounded-full bg-red-50 text-red-600 font-bold">noindex</span>
                    </div>
                    <p class="mt-1.5 text-lg font-extrabold text-slate-900">0% Kebocoran PII</p>
                    <svg viewBox="0 0 180 42" class="w-full h-10 mt-1" fill="none">
                        <path d="M4 34 L 40 28 L 78 30 L 116 18 L 148 20 L 176 8" stroke="#DC2626" stroke-width="2.5" stroke-linecap="round" />
                        <path d="M4 38 L 52 34 L 96 24 L 138 14 L 176 12" stroke="#2563EB" stroke-width="1.8" stroke-linecap="round" opacity="0.7" />
                    </svg>
                    <div class="mt-2 flex justify-end">
                        <span class="px-2.5 py-1 rounded-full bg-red-600 text-white text-[10px] font-semibold">UU PDP Guard</span>
                    </div>
                </div>
            </div>
            <h3 class="mt-5 text-base font-bold text-slate-900">Verifikasi HRD instan &amp; privat.</h3>
            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed flex-1">
                Perusahaan cukup memindai QR Code pada SKL untuk memvalidasi kelulusan tanpa melihat NISN atau tanggal lahir.
            </p>
            <a href="{{ route('login') }}" class="mt-4 inline-block text-xs font-bold text-slate-900 hover:text-red-600 underline underline-offset-4">
                Masuk Portal Siswa
            </a>
        </div>
    </div>
</section>

{{-- Section 4: Split Rounded Showcase Container (1:1 Reference Bottom Container + Live Data) --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <div class="rounded-[28px] bg-slate-100/80 border border-slate-200/70 p-6 sm:p-10 space-y-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
            <div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 leading-tight">
                    Lebih banyak ruang<br>
                    <span class="text-blue-600">talenta unggulan.</span>
                </h2>
            </div>
            <div class="space-y-4">
                <p class="text-sm text-slate-600 leading-relaxed">
                    Seluruh alumni yang telah memenuhi standar portofolio dan persetujuan wali tampil rapi dalam direktori berbasis jurusan, angkatan, dan keahlian.
                </p>
                <form method="GET" action="{{ route('public.alumni.index') }}" class="flex flex-col sm:flex-row gap-2.5">
                    <input type="text" name="q" placeholder="Cari nama, keahlian (Laravel, MikroTik), jurusan..."
                        class="flex-1 rounded-full bg-white border border-slate-300 px-4 py-2.5 text-xs text-slate-900 focus:border-blue-600 focus:outline-none">
                    <button type="submit" class="rounded-full bg-slate-950 hover:bg-blue-600 text-white px-5 py-2.5 text-xs font-semibold transition cursor-pointer">
                        Jelajahi Direktori &rarr;
                    </button>
                </form>
            </div>
        </div>

        @if ($featuredAlumni->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($featuredAlumni as $card)
                    @include('public.partials.profile-card', ['card' => $card])
                @endforeach
            </div>
        @else
            <div class="rounded-2xl bg-white border border-slate-200 p-8 text-center text-sm text-slate-500">
                Belum ada profil publik yang memenuhi kriteria publikasi.
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 space-y-3">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-red-600"></span>
                    <span>Direktori per Angkatan</span>
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach ($cohorts as $cohort)
                        <a href="{{ route('public.angkatan.show', $cohort->cohort_year) }}"
                            class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-blue-50 hover:text-blue-700 text-xs font-semibold text-slate-700 transition">
                            Angkatan {{ $cohort->cohort_year }} ({{ $cohort->total }})
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 space-y-3">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                    <span>Keahlian Populer</span>
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach ($skills as $skill)
                        <a href="{{ route('public.keahlian.show', $skill->slug) }}"
                            class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-amber-50 hover:text-amber-800 text-xs font-semibold text-slate-700 transition">
                            {{ $skill->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

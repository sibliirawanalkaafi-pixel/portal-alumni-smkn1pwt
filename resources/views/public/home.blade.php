@extends('layouts.app')

@section('title', 'SMK Negeri 1 Nusantara — Portal Kelulusan, Karya & Direktori Alumni')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="Portal resmi SMK Negeri 1 Nusantara untuk cek kelulusan SKL digital, verifikasi kredensial HRD, etalase karya siswa, dan direktori alumni terverifikasi.">
    <link rel="canonical" href="{{ url('/') }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('hero_header')
<div class="bg-white p-2 sm:p-3">
    <section class="relative rounded-[28px] sm:rounded-[34px] hero-sky-backdrop overflow-hidden border border-[#0084f4]/15 lg:h-[calc(100vh-1.5rem)] lg:min-h-[620px] flex flex-col justify-between" x-data="{ mobileNav: false }">
        {{-- Floating Navbar --}}
        <header class="relative z-20 w-full max-w-[1360px] mx-auto px-4 sm:px-8 pt-4 pb-1 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3 text-white font-bold tracking-tight text-base sm:text-lg shrink-0">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white text-[#0f172a] text-xs font-bold shadow-xs">
                    S1
                </span>
                <span>SMK Nusantara</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 p-1.5 text-sm font-medium text-white">
                <a href="{{ url('/') }}" class="px-4 py-1.5 rounded-full bg-white/20 transition">Beranda</a>
                <a href="#jurusan" class="px-4 py-1.5 rounded-full hover:bg-white/20 transition">Jurusan</a>
                <a href="{{ route('public.karya.index') }}" class="px-4 py-1.5 rounded-full hover:bg-white/20 transition">Karya</a>
                <a href="{{ route('public.alumni.index') }}" class="px-4 py-1.5 rounded-full hover:bg-white/20 transition">Alumni</a>
                <a href="{{ route('public.pengumuman.index') }}" class="px-4 py-1.5 rounded-full hover:bg-white/20 transition">Pengumuman</a>
                <a href="{{ route('cek-kelulusan.show') }}" class="px-4 py-1.5 rounded-full hover:bg-white/20 transition">Cek Kelulusan</a>
            </nav>

            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    @php $user = auth()->user(); @endphp
                    <x-ui.button :href="$user->isAdmin() ? route('admin.dashboard') : ($user->isTeacher() ? route('teacher.dashboard') : route('portal.dashboard'))" variant="pill" size="md" data-motion-press>
                        <i data-lucide="graduation-cap" class="h-4 w-4 text-[#0084f4]"></i>
                        <span>Portal Saya</span>
                    </x-ui.button>
                @else
                    <x-ui.button :href="route('login')" variant="pill" size="md" data-motion-press>
                        <i data-lucide="log-in" class="h-4 w-4 text-[#0084f4]"></i>
                        <span>Masuk Portal</span>
                    </x-ui.button>
                @endauth

                <button type="button"
                    @click="mobileNav = !mobileNav"
                    :aria-expanded="mobileNav.toString()"
                    aria-controls="hero-mobile-nav"
                    aria-label="Toggle menu navigasi"
                    class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white hover:bg-white/25 transition cursor-pointer">
                    <span x-show="!mobileNav"><i data-lucide="menu" class="h-5 w-5"></i></span>
                    <span x-show="mobileNav" x-cloak><i data-lucide="x" class="h-5 w-5"></i></span>
                </button>
            </div>
        </header>

        {{-- Mobile Drawer --}}
        <div id="hero-mobile-nav"
            x-show="mobileNav"
            x-cloak
            @keydown.escape.window="mobileNav = false"
            class="lg:hidden relative z-20 mx-4 mb-2 rounded-2xl bg-white/95 backdrop-blur-md border border-white/60 p-3 shadow-lg">
            <nav aria-label="Menu mobile" class="flex flex-col gap-1 text-sm font-semibold text-[#0f172a]">
                <a href="{{ url('/') }}" @click="mobileNav = false" class="px-4 py-2.5 rounded-xl bg-[#f2f6fb] text-[#0084f4]">Beranda</a>
                <a href="#jurusan" @click="mobileNav = false" class="px-4 py-2.5 rounded-xl hover:bg-[#f2f6fb] hover:text-[#0084f4] transition">Jurusan</a>
                <a href="{{ route('public.karya.index') }}" @click="mobileNav = false" class="px-4 py-2.5 rounded-xl hover:bg-[#f2f6fb] hover:text-[#0084f4] transition">Karya</a>
                <a href="{{ route('public.alumni.index') }}" @click="mobileNav = false" class="px-4 py-2.5 rounded-xl hover:bg-[#f2f6fb] hover:text-[#0084f4] transition">Alumni</a>
                <a href="{{ route('public.pengumuman.index') }}" @click="mobileNav = false" class="px-4 py-2.5 rounded-xl hover:bg-[#f2f6fb] hover:text-[#0084f4] transition">Pengumuman</a>
                <a href="{{ route('cek-kelulusan.show') }}" @click="mobileNav = false" class="px-4 py-2.5 rounded-xl hover:bg-[#f2f6fb] hover:text-[#0084f4] transition">Cek Kelulusan</a>
            </nav>
        </div>

        {{-- Section 1: Hero Display Headline + Mixed Serif + Dual Pill CTAs --}}
        <div class="relative z-20 w-full max-w-5xl mx-auto px-4 sm:px-6 pt-2 sm:pt-4 text-center">
            <div data-motion-hero class="inline-flex items-center gap-2 rounded-full bg-white/15 backdrop-blur-md border border-white/25 px-3.5 py-1 text-xs font-medium text-white/95">
                <i data-lucide="building-2" class="h-3.5 w-3.5"></i>
                <span>SMK Negeri 1 Nusantara &middot; NPSN 20219312</span>
            </div>

            <h1 data-motion-hero class="mt-2.5 text-[2.35rem] sm:text-[3.35rem] lg:text-[4rem] font-bold tracking-[-0.035em] leading-[1.03] text-white">
                Karya Teruji,<br>
                <span class="font-bold">Lulusan Siap Kerja.</span>
            </h1>

            <p data-motion-hero class="mt-2.5 text-sm sm:text-base text-white/90 max-w-xl mx-auto leading-[1.55]">
                Portofolio siswa tervalidasi guru produktif, SKL digital ber-QR resmi, dan direktori alumni terverifikasi dalam satu portal sekolah.
            </p>

            <div data-motion-hero class="mt-4 flex flex-wrap items-center justify-center gap-3">
                <x-ui.button :href="route('cek-kelulusan.show')" variant="default" size="lg" data-motion-press>
                    <i data-lucide="file-check-2" class="h-4 w-4"></i>
                    <span>Cek Kelulusan Resmi</span>
                </x-ui.button>
                <x-ui.button :href="route('public.karya.index')" variant="pill" size="lg" data-motion-press>
                    <i data-lucide="book-open" class="h-4 w-4 text-[#0084f4]"></i>
                    <span>Jelajahi Karya</span>
                </x-ui.button>
            </div>
        </div>

        {{-- 3-Part Focal Cluster (Interactive Device Preview + 3D Cursor Tilt) --}}
        <div data-motion-hero-cards class="w-full max-w-[1060px] mx-auto px-4 sm:px-6 pt-4 pb-4 sm:pb-6 grid grid-cols-1 md:grid-cols-3 gap-5 items-end relative z-20">
            {{-- Left Tilted Card: Serapan Lulusan --}}
            <div data-motion-card class="hidden md:block">
                <div data-motion-tilt>
                    <div class="bg-white/95 rounded-2xl p-4 sm:p-5 border border-white shadow-[0_22px_48px_-14px_rgba(15,23,42,0.22)] -rotate-[4deg] translate-y-2">
                        <div class="flex items-center justify-between text-xs font-medium text-[#64748b]">
                            <span>Serapan Lulusan</span>
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#dbeeff] text-[#0267c1]">
                                <i data-lucide="users" class="h-3.5 w-3.5"></i>
                            </span>
                        </div>
                        <p class="mt-2 text-2xl sm:text-3xl font-bold text-[#0f172a] tabular-nums tracking-tight">
                            {{ $schoolStats['tracer_absorbed_count'] }}/{{ max($schoolStats['alumni_count'], 1) }}
                        </p>
                        <p class="text-xs sm:text-sm text-[#64748b] mt-0.5">Bekerja, kuliah &amp; wirausaha</p>
                        <div class="mt-3 pt-2.5 border-t border-slate-200/75 flex items-center justify-between text-xs font-semibold text-[#0084f4]">
                            <span>{{ $schoolStats['works_count'] }} karya tervalidasi</span>
                            <span class="inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Center Upright Interactive Device / Portal Preview Frame --}}
            <div data-motion-card class="relative z-10" x-data="{ tab: 'skl' }">
                <div data-motion-tilt>
                    <div class="rounded-[28px] bg-[#0f172a] p-2 shadow-[0_28px_60px_-14px_rgba(15,23,42,0.45)] border border-white/20">
                        <div class="rounded-[22px] bg-gradient-to-b from-[#0f172a] via-[#111c33] to-[#0a2a4f] text-white px-4 pt-2.5 pb-3.5 space-y-2.5 border border-white/10">
                            <div class="flex items-center justify-between text-[11px] text-white/75">
                                <span class="inline-flex items-center gap-1.5 font-medium">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    Portal Resmi &middot; {{ date('Y') }}
                                </span>
                                <i data-lucide="shield-check" class="h-3.5 w-3.5 text-[#38bdf8]"></i>
                            </div>

                            {{-- Interactive Live Tab Switcher --}}
                            <div class="grid grid-cols-3 gap-1 rounded-xl bg-white/10 p-1 text-[11px] font-semibold">
                                <button type="button" @click="tab = 'skl'"
                                    :class="tab === 'skl' ? 'bg-white text-[#0f172a] shadow-2xs' : 'text-white/75 hover:text-white'"
                                    class="rounded-lg py-1 px-2 transition cursor-pointer">SKL Digital</button>
                                <button type="button" @click="tab = 'karya'"
                                    :class="tab === 'karya' ? 'bg-white text-[#0f172a] shadow-2xs' : 'text-white/75 hover:text-white'"
                                    class="rounded-lg py-1 px-2 transition cursor-pointer">Logbook</button>
                                <button type="button" @click="tab = 'hrd'"
                                    :class="tab === 'hrd' ? 'bg-white text-[#0f172a] shadow-2xs' : 'text-white/75 hover:text-white'"
                                    class="rounded-lg py-1 px-2 transition cursor-pointer">QR HRD</button>
                            </div>

                            <div class="min-h-[82px]">
                                <div x-show="tab === 'skl'" class="space-y-2">
                                    <div>
                                        <p class="text-[11px] text-sky-300 font-semibold">Gerbang NISN &amp; PIN</p>
                                        <p class="text-sm sm:text-base font-bold leading-snug">SKL Digital Terenkripsi</p>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2 text-center">
                                        <a href="{{ route('cek-kelulusan.show') }}"
                                            class="rounded-lg bg-[#0084f4] text-white hover:bg-[#0267c1] py-1.5 px-3 text-xs font-semibold transition">
                                            Cek SKL
                                        </a>
                                        <a href="{{ route('public.alumni.index') }}"
                                            class="rounded-lg bg-white/12 hover:bg-white/20 border border-white/15 text-white py-1.5 px-3 text-xs font-semibold transition">
                                            Direktori
                                        </a>
                                    </div>
                                </div>

                                <div x-show="tab === 'karya'" x-cloak class="space-y-2">
                                    <div>
                                        <p class="text-[11px] text-emerald-300 font-semibold">Validasi Guru Produktif</p>
                                        <p class="text-sm sm:text-base font-bold leading-snug">{{ $schoolStats['works_count'] }} Karya Terkurasi</p>
                                    </div>
                                    <a href="{{ route('public.karya.index') }}"
                                        class="flex items-center justify-between rounded-lg bg-white/12 hover:bg-white/20 border border-white/15 px-3 py-1.5 text-xs font-semibold transition">
                                        <span>Buka Etalase Portofolio</span>
                                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                    </a>
                                </div>

                                <div x-show="tab === 'hrd'" x-cloak class="space-y-2">
                                    <div>
                                        <p class="text-[11px] text-sky-300 font-semibold">Tanpa PII &middot; Kepatuhan UU PDP</p>
                                        <p class="text-sm sm:text-base font-bold leading-snug">Cek Keaslian 26-ULID</p>
                                    </div>
                                    <a href="{{ route('verify.lookup') }}"
                                        class="flex items-center justify-between rounded-lg bg-emerald-600 hover:bg-emerald-500 px-3 py-1.5 text-xs font-semibold text-white transition">
                                        <span>Mulai Verifikasi HRD</span>
                                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="rounded-xl bg-white/10 border border-white/15 px-3 py-2 flex items-center justify-between gap-2">
                                <div class="flex -space-x-1.5">
                                    @forelse ($featuredAlumni->take(4) as $alumniChip)
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-white text-[#0f172a] border border-[#0f172a] text-[10px] font-bold">
                                            {{ strtoupper(substr($alumniChip['name'], 0, 2)) }}
                                        </span>
                                    @empty
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-white text-[#0f172a] text-[10px] font-bold">S1</span>
                                    @endforelse
                                </div>
                                <span class="text-[11px] text-white/90 font-semibold tabular-nums">{{ $schoolStats['alumni_count'] }} Alumni Terdata</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Tilted Card: Logbook Karya Terbaru --}}
            <div data-motion-card class="hidden md:block">
                <div data-motion-tilt>
                    <div class="bg-white/95 rounded-2xl p-4 sm:p-5 border border-white shadow-[0_22px_48px_-14px_rgba(15,23,42,0.22)] rotate-[4deg] translate-y-2">
                        <div class="flex items-center justify-between text-xs font-medium text-[#64748b]">
                            <span>Logbook Karya Terbaru</span>
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#dbeeff] text-[#0267c1]">
                                <i data-lucide="award" class="h-3.5 w-3.5"></i>
                            </span>
                        </div>
                        <p class="mt-2 text-sm sm:text-base font-bold text-[#0f172a] leading-snug line-clamp-2">
                            {{ $featuredWorks->first()['title'] ?? 'Portofolio Siswa' }}
                        </p>
                        <svg viewBox="0 0 180 36" class="w-full h-9 mt-1.5" fill="none" aria-hidden="true">
                            <path d="M4 30 C 36 26, 58 20, 88 22 C 118 24, 140 10, 176 6"
                                stroke="#dbeeff" stroke-width="2.4" stroke-linecap="round" />
                            <path d="M4 30 C 36 26, 58 20, 88 22 C 118 24, 140 10, 176 6"
                                stroke="#0084f4" stroke-width="2.4" stroke-linecap="round" class="laser-path" />
                        </svg>
                        <a href="{{ route('public.karya.index') }}" class="mt-1.5 inline-flex items-center gap-1 text-xs font-semibold text-[#0084f4] hover:text-[#0267c1] transition">
                            <span>Lihat galeri karya</span>
                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('content')
{{-- Section 2: About / Profil Sekolah + 3 Asymmetric Bento Cards (100vh) --}}
<section data-motion-reveal class="lg:min-h-screen lg:flex lg:flex-col lg:justify-center max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-8 space-y-8">
    <div data-motion-item class="flex items-center justify-between text-xs sm:text-sm font-semibold text-[#64748b] border-b border-slate-200/75 pb-3.5">
        <div class="inline-flex items-center gap-2">
            <span class="inline-flex h-7 px-2.5 items-center justify-center rounded-lg bg-emerald-600 text-xs font-bold text-white tabular-nums">01</span>
            <span class="inline-flex items-center rounded-lg bg-[#0084f4] px-3.5 py-1 text-[11px] font-semibold text-white">Profil Sekolah</span>
            <span class="hidden sm:inline text-xs text-[#64748b]">NPSN 20219312</span>
        </div>
        <span>{{ date('Y') }}</span>
    </div>

    <p data-motion-item class="text-2xl sm:text-3xl lg:text-[2.25rem] font-semibold tracking-tight leading-[1.35] max-w-5xl">
        <span class="text-[#0f172a]">SMK Negeri 1 Nusantara membekali lulusan dengan kompetensi keahlian terukur dan portofolio nyata.</span>
        <span class="text-[#64748b]">Setiap karya proyek, PKL, dan UKK divalidasi guru produktif sebelum diterbitkan bersama SKL digital ber-QR.</span>
    </p>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        {{-- Card 1: Real SMK Lab Photo --}}
        <div data-motion-item data-motion-parallax class="group md:col-span-4 rounded-[26px] bg-[#0f172a] p-3 flex flex-col justify-between min-h-[280px] lg:min-h-[300px]">
            <div class="rounded-[18px] overflow-hidden relative flex-1 min-h-[250px]">
                <img src="{{ asset('images/smk-lab-activity.webp') }}" alt="Aktivitas praktik laboratorium siswa SMK Negeri 1 Nusantara" class="w-full h-full object-cover absolute inset-0 group-hover:scale-[1.03] transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a]/90 via-[#0f172a]/20 to-transparent"></div>
                <div class="relative z-10 h-full p-6 flex flex-col justify-end text-white">
                    <p data-motion-count="{{ $schoolStats['majors_count'] }}" class="text-4xl lg:text-5xl font-bold tabular-nums">{{ $schoolStats['majors_count'] }}</p>
                    <p class="text-sm text-white/90 font-medium mt-1">Program Keahlian Terakreditasi A</p>
                </div>
            </div>
        </div>

        {{-- Card 2: 100% Terverifikasi Guru & LSP + Sambutan --}}
        <div data-motion-item class="md:col-span-4 rounded-[26px] bg-[#f8fafc] border border-slate-200/90 p-4 flex flex-col justify-between gap-4 min-h-[280px] lg:min-h-[300px]">
            <div class="rounded-2xl bg-white border border-slate-200/75 p-5 flex items-center justify-between gap-3 shadow-2xs">
                <div>
                    <p data-motion-count="100" data-motion-suffix="%" class="text-4xl font-bold text-[#0f172a] tabular-nums">100%</p>
                    <p class="text-xs font-semibold text-[#0084f4] mt-1">Terverifikasi Guru &amp; LSP</p>
                </div>
                <div class="flex -space-x-2">
                    @forelse ($featuredAlumni->take(3) as $alumniAvatar)
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#dbeeff] border-2 border-white text-[#0267c1] text-xs font-bold">
                            {{ strtoupper(substr($alumniAvatar['name'], 0, 2)) }}
                        </span>
                    @empty
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#dbeeff] border-2 border-white text-[#0267c1] text-xs font-bold">S1</span>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200/75 p-5 flex-1 flex items-center shadow-2xs">
                <p class="text-sm text-[#64748b] leading-relaxed">
                    &ldquo;Setiap lulusan membawa bukti karya nyata yang siap ditelusuri industri.&rdquo; &mdash; <strong class="text-[#0f172a]">Drs. H. Ahmad Fauzan, M.Pd.</strong>
                </p>
            </div>
        </div>

        {{-- Card 3: Deep Slate Split Card Karya + Gerbang Siswa --}}
        <div data-motion-item class="md:col-span-4 rounded-[26px] bg-[#0f172a] border border-slate-800 p-4 flex flex-col justify-between gap-4 min-h-[280px] lg:min-h-[300px] text-white">
            <div class="rounded-2xl bg-white/8 border border-white/10 p-5 space-y-2 flex-1">
                <div class="flex items-center justify-between">
                    <p data-motion-count="{{ $schoolStats['works_count'] }}" class="text-4xl lg:text-5xl font-bold text-white tabular-nums">{{ $schoolStats['works_count'] }}</p>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#0084f4]/20 text-[#38bdf8]">
                        <i data-lucide="award" class="h-5 w-5"></i>
                    </span>
                </div>
                <p class="text-base font-bold text-white">Karya Tervalidasi</p>
                <p class="text-sm text-white/70 leading-relaxed">Proyek, PKL &amp; UKK dari kelas XI hingga alumni.</p>
            </div>
            <div class="rounded-2xl bg-white text-[#0f172a] px-4 py-3 flex items-center justify-between gap-3">
                <span class="text-xs sm:text-sm font-semibold text-[#64748b]">Gerbang Siswa</span>
                <x-ui.button :href="route('cek-kelulusan.show')" variant="default" size="sm" data-motion-press>
                    Cek Kelulusan Resmi
                </x-ui.button>
            </div>
        </div>
    </div>
</section>

{{-- Section 3: Asymmetric Bento "Dirancang untuk Siswa & Industri" (#jurusan, 100vh) --}}
<section id="jurusan" data-motion-reveal class="lg:min-h-screen lg:flex lg:flex-col lg:justify-center max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-8 space-y-8">
    <div data-motion-item class="text-center max-w-2xl mx-auto space-y-2.5">
        <div class="inline-flex items-center gap-2">
            <span class="inline-flex h-7 px-2.5 items-center justify-center rounded-lg bg-emerald-600 text-xs font-bold text-white tabular-nums">02</span>
            <span class="inline-flex items-center rounded-lg bg-[#0084f4] px-3.5 py-1 text-[11px] font-semibold text-white">
                Kompetensi Keahlian
            </span>
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-bold tracking-[-0.03em] leading-[1.12] text-[#0f172a]">
            Dirancang untuk <span class="text-[#0084f4]">Siswa &amp; Industri</span>
        </h2>
        <p class="text-sm sm:text-base text-[#64748b]">
            Standar validasi guru produktif, dokumen SKL digital ber-QR, dan portofolio lintas jurusan dalam satu ekosistem.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        {{-- Left Tall Bento Card (4 Cols, spans 2 rows) — Deep Midnight Anchor --}}
        <div data-motion-item class="group lg:col-span-4 lg:row-span-2 rounded-[26px] bg-[#0f172a] border border-slate-800 p-4 sm:p-5 flex flex-col justify-between gap-4">
            <div class="rounded-2xl bg-slate-900 border border-white/10 overflow-hidden relative h-48 sm:h-52">
                <img src="{{ asset('images/smk-lab-activity.webp') }}" alt="Aktivitas praktik siswa SMK Negeri 1 Nusantara" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500">
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 text-[11px] font-bold text-[#0f172a] shadow-2xs">
                    LSP P1 &middot; BNSP
                </span>
            </div>

            <div class="rounded-2xl bg-white p-5 space-y-4">
                <p class="text-lg font-bold text-[#0f172a] leading-snug">
                    Logbook proyek, PKL, dan UKK dinilai langsung oleh guru produktif sesuai jurusan.
                </p>
                <a href="{{ route('public.alumni.index') }}" data-motion-press
                    class="inline-flex items-center gap-3 rounded-full bg-[#0f172a] hover:bg-[#0084f4] text-white pl-5 pr-2 py-2 text-xs sm:text-sm font-semibold transition">
                    <span>Jelajahi Direktori</span>
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-[#0f172a]">
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                    </span>
                </a>
            </div>
        </div>

        {{-- Right Top-Left Bento Card (4 Cols) --}}
        <div data-motion-item class="lg:col-span-4 rounded-[26px] bg-[#f8fafc] border border-slate-200/90 p-4 flex flex-col justify-between gap-3.5 min-h-[210px] hover:border-[#0084f4]/40 transition">
            <div class="rounded-2xl bg-white border border-slate-200/75 p-4 flex items-center justify-between">
                <span class="inline-flex h-10 w-10 rounded-xl bg-[#dbeeff] text-[#0267c1] items-center justify-center">
                    <i data-lucide="file-check-2" class="h-5 w-5"></i>
                </span>
                <x-ui.badge variant="default">SHA-256 &middot; PIN</x-ui.badge>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200/75 p-4 flex-1 flex items-center shadow-2xs">
                <p class="text-sm sm:text-base font-bold text-[#0f172a] leading-snug">
                    SKL digital terenkripsi. <span class="font-medium text-[#64748b]">Dikunci permanen dengan kode QR verifikasi instan.</span>
                </p>
            </div>
        </div>

        {{-- Right Top-Right Bento Card (4 Cols) --}}
        @php
            $absorptionPct = (int) min(100, round(($schoolStats['tracer_absorbed_count'] / max($schoolStats['alumni_count'], 1)) * 100));
        @endphp
        <div data-motion-item class="lg:col-span-4 rounded-[26px] bg-[#f8fafc] border border-slate-200/90 p-4 flex flex-col justify-between gap-3.5 min-h-[210px] hover:border-[#0084f4]/40 transition">
            <div class="rounded-2xl bg-white border border-slate-200/75 p-4 space-y-2.5">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-4xl font-bold text-[#0f172a] tabular-nums tracking-tight">
                            {{ $schoolStats['tracer_absorbed_count'] }}/{{ max($schoolStats['alumni_count'], 1) }}
                        </p>
                        <p class="text-xs text-[#64748b] mt-1">
                            {{ $schoolStats['working_count'] }} bekerja &middot; {{ $schoolStats['studying_count'] }} kuliah &middot; {{ $schoolStats['entrepreneur_count'] }} usaha
                        </p>
                    </div>
                    <span class="inline-flex h-10 w-10 rounded-xl bg-emerald-50 text-emerald-700 items-center justify-center shrink-0">
                        <i data-lucide="shield-check" class="h-5 w-5"></i>
                    </span>
                </div>
                <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-600" style="width: {{ $absorptionPct }}%"></div>
                </div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200/75 p-4 flex-1 flex items-center shadow-2xs">
                <p class="text-xs font-semibold text-[#0084f4]">
                    Alumni terserap industri &amp; perguruan tinggi dengan kepatuhan privasi UU PDP.
                </p>
            </div>
        </div>

        {{-- Right Bottom Wide Bento Card (8 Cols) — Sky Blue Highlight Card --}}
        <div data-motion-item class="lg:col-span-8 rounded-[26px] bg-gradient-to-b from-[#bce5fe] via-[#d8f1ff] to-[#eef8ff] p-4 sm:p-5 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            <div class="md:col-span-5 rounded-2xl bg-white/95 border border-white p-5 h-full flex items-center">
                <p class="text-base font-bold text-[#0f172a] leading-snug">
                    Program Keahlian <span class="font-medium text-[#64748b]">memudahkan industri menelusuri karya dan kompetensi lulusan.</span>
                </p>
            </div>
            <div class="md:col-span-7 grid grid-cols-2 gap-2.5">
                @foreach ($majors as $major)
                    <a href="{{ route('public.jurusan.show', $major->slug) }}"
                        class="rounded-2xl bg-white border border-white hover:border-[#0084f4] hover:-translate-y-0.5 p-3.5 transition-all duration-200 group shadow-2xs">
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-xs font-bold text-[#0084f4]">{{ $major->code }}</span>
                            <span class="text-[11px] text-[#64748b] tabular-nums">{{ $major->student_profiles_count }} alumni</span>
                        </div>
                        <p class="text-xs font-bold text-[#0f172a] group-hover:text-[#0084f4] transition mt-1 truncate">{{ $major->name }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Section 4: 4-Column Cards "Verifikasi Cepat & Informasi Resmi" (100vh) --}}
<section data-motion-reveal class="lg:min-h-screen lg:flex lg:flex-col lg:justify-center max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-8 space-y-8">
    <div data-motion-item class="text-center max-w-2xl mx-auto space-y-2.5">
        <div class="inline-flex items-center gap-2">
            <span class="inline-flex h-7 px-2.5 items-center justify-center rounded-lg bg-emerald-600 text-xs font-bold text-white tabular-nums">03</span>
            <span class="inline-flex items-center rounded-lg bg-[#0084f4] px-3.5 py-1 text-[11px] font-semibold text-white">
                Layanan &amp; Pengumuman
            </span>
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-bold tracking-[-0.03em] leading-[1.12] text-[#0f172a]">
            Verifikasi Cepat &amp; <span class="text-[#0084f4]">Informasi Resmi</span>
        </h2>
        <p class="text-sm sm:text-base text-[#64748b]">
            Validasi keaslian SKL lulusan untuk HRD serta papan pengumuman resmi Tata Usaha &amp; BKK.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Card 1: Quick HRD Verification Form (High-Contrast Slate Anchor) --}}
        <article data-motion-item class="rounded-[26px] bg-[#0f172a] border border-slate-800 p-4 flex flex-col justify-between gap-3.5 min-h-[320px] text-white">
            <div class="rounded-2xl bg-white/8 border border-white/10 p-5 space-y-2.5 flex-1">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center rounded-lg bg-[#0084f4] px-3 py-1 text-[11px] font-semibold text-white">Layanan HRD</span>
                    <a href="{{ route('verify.lookup') }}" class="text-xs font-semibold text-sky-300 hover:underline">Panduan</a>
                </div>
                <h3 class="text-base font-bold text-white">Verifikasi SKL Digital</h3>
                <p class="text-xs text-white/75 leading-relaxed">
                    Masukkan kode verifikasi 26-karakter di bawah QR Code SKL tanpa membuka data pribadi siswa.
                </p>
            </div>

            <form method="POST" action="{{ route('verify.lookup.submit') }}" class="rounded-2xl bg-white p-4 space-y-2.5 text-[#0f172a]">
                @csrf
                <label for="home_verification_code" class="sr-only">Kode Verifikasi SKL</label>
                <x-ui.input id="home_verification_code" type="text" name="verification_code" maxlength="40" required
                    placeholder="Kode ULID 26 karakter" class="rounded-full font-mono text-xs bg-[#f2f6fb]" />
                <x-ui.button type="submit" variant="default" size="md" class="w-full" data-motion-press>
                    <i data-lucide="search" class="h-3.5 w-3.5"></i>
                    <span>Verifikasi Sekarang</span>
                </x-ui.button>
            </form>
        </article>

        {{-- Cards 2-4: 3 Pengumuman Terbaru Sekolah (Editorial White) --}}
        @forelse ($announcements->take(3) as $item)
            <article data-motion-item class="group rounded-[26px] bg-[#f8fafc] border border-slate-200/90 p-4 flex flex-col justify-between gap-3.5 min-h-[320px] hover:-translate-y-1 hover:border-[#0084f4]/40 transition-all duration-300">
                <div class="rounded-2xl bg-white border border-slate-200/75 p-5 space-y-2.5 flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <x-ui.badge variant="default">{{ $item->category->label() }}</x-ui.badge>
                        @if ($item->is_pinned)
                            <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">Penting</span>
                        @endif
                    </div>
                    <h3 class="text-base font-bold text-[#0f172a] leading-snug">
                        <a href="{{ route('public.pengumuman.show', $item->slug) }}" class="hover:text-[#0084f4] transition">
                            {{ $item->title }}
                        </a>
                    </h3>
                    <p class="text-xs text-[#64748b] leading-relaxed line-clamp-4">
                        &ldquo;{{ $item->summary }}&rdquo;
                    </p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/75 px-4 py-3 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="inline-flex h-8 w-8 rounded-full bg-[#0f172a] text-white text-[10px] font-bold items-center justify-center shrink-0">
                            TU
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[#0f172a] truncate">Tata Usaha</p>
                            <p class="text-[11px] text-[#64748b]">{{ $item->published_at?->format('d M Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('public.pengumuman.show', $item->slug) }}" aria-label="Baca pengumuman"
                        class="inline-flex h-8 w-8 rounded-full bg-[#f2f6fb] items-center justify-center text-[#0f172a] group-hover:bg-[#0084f4] group-hover:text-white transition shrink-0">
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </article>
        @empty
            <div class="sm:col-span-3 rounded-[26px] bg-[#f8fafc] border border-slate-200/90 p-6 flex items-center justify-center text-sm text-[#0f172a]">
                Belum ada pengumuman sekolah yang dipublikasikan.
            </div>
        @endforelse
    </div>

    <div class="flex justify-center">
        <a href="{{ route('public.pengumuman.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0084f4] hover:text-[#0267c1] transition">
            <span>Lihat semua pengumuman &amp; BKK</span>
            <i data-lucide="chevron-right" class="h-4 w-4"></i>
        </a>
    </div>
</section>

{{-- Section 5: 3 Langkah Menuju Karier (100vh — 3-Card Sky-Blue Folder Layout) --}}
<section data-motion-reveal class="lg:min-h-screen lg:flex lg:flex-col lg:justify-center max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-8 space-y-8">
    <div data-motion-item class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-2.5">
            <div class="inline-flex items-center gap-2">
                <span class="inline-flex h-7 px-2.5 items-center justify-center rounded-lg bg-emerald-600 text-xs font-bold text-white tabular-nums">04</span>
                <span class="inline-flex items-center rounded-lg bg-[#0084f4] px-3.5 py-1 text-[11px] font-semibold text-white">
                    Alur Kerja
                </span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-[3rem] font-bold tracking-[-0.03em] leading-[1.1] text-[#0f172a]">
                Tiga Langkah Menuju <span class="font-bold text-[#0084f4]">Karier</span>
            </h2>
            <p class="text-base text-[#64748b] mt-2">Alur terstruktur dari kelas XI hingga pengesahan kelulusan dan profil alumni publik.</p>
        </div>
        <x-ui.button :href="route('login')" variant="outline" size="lg">
            Masuk Portal Siswa
        </x-ui.button>
    </div>

    <div class="relative grid grid-cols-1 lg:grid-cols-3 gap-6 items-end">
        {{-- Desktop Horizontal Laser Progress Beam connecting Langkah 1 -> 2 -> 3 --}}
        <svg viewBox="0 0 1200 28" preserveAspectRatio="none" aria-hidden="true"
            class="hidden lg:block pointer-events-none absolute top-[54%] left-[12%] w-[76%] h-7 -z-10">
            <path d="M0 14 L1200 14" stroke="#e2e8f0" stroke-width="2" stroke-dasharray="6 8" />
            <path d="M0 14 L1200 14" stroke="#0084f4" stroke-width="2.5" stroke-linecap="round" class="laser-path" />
        </svg>

        {{-- Step 1: Left Folder Tab --}}
        <div data-motion-item class="relative pt-6 transition-transform duration-300 hover:-translate-y-1.5">
            <div aria-hidden="true" class="hidden lg:block absolute top-0 left-0 h-6 w-[40%] rounded-tl-[26px] bg-[#bce5fe]"></div>
            <svg aria-hidden="true" viewBox="0 0 48 24" preserveAspectRatio="none" class="hidden lg:block absolute top-0 left-[40%] -ml-px h-6 w-12 text-[#bce5fe]" fill="currentColor">
                <path d="M0 0 C18 0, 24 24, 48 24 L0 24 Z" />
            </svg>
            <article class="bg-gradient-to-b from-[#bce5fe] via-[#d8f1ff] to-[#eef8ff] p-4 sm:p-5 flex flex-col justify-between gap-4 rounded-[26px] lg:rounded-tl-none min-h-[360px]">
                <div class="rounded-2xl bg-white/95 border border-white p-5 space-y-3 flex-1 flex flex-col justify-center">
                    <div class="flex items-center justify-between text-xs font-semibold text-[#64748b]">
                        <span>Logbook Kelas XI–XII</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#f2f6fb] text-[#0084f4]">Langkah 1</span>
                    </div>
                    <p class="text-sm font-bold text-[#0f172a]">Proyek Praktik &amp; PKL</p>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <span class="rounded-xl bg-[#f2f6fb] px-3 py-2 text-[#0f172a] font-medium text-center">Narasi Studi</span>
                        <span class="rounded-xl bg-[#f2f6fb] px-3 py-2 text-[#0f172a] font-medium text-center">Bukti WebP</span>
                    </div>
                </div>
                <div class="rounded-2xl bg-white p-4 sm:p-5 border border-white shadow-2xs space-y-1.5">
                    <h3 class="text-base font-bold text-[#0f172a]">Catat Karya Sejak XI</h3>
                    <p class="text-xs text-[#64748b] leading-relaxed">
                        Siswa mendokumentasikan proyek praktik, laporan PKL, serta sertifikat keahlian pada logbook pribadi secara bertahap.
                    </p>
                </div>
            </article>
        </div>

        {{-- Step 2: Middle Flat Card --}}
        <div data-motion-item class="relative lg:mt-8 transition-transform duration-300 hover:-translate-y-1.5">
            <article class="bg-gradient-to-b from-[#bce5fe] via-[#d8f1ff] to-[#eef8ff] p-4 sm:p-5 flex flex-col justify-between gap-4 rounded-[26px] min-h-[325px]">
                <div class="rounded-2xl bg-white/95 border border-white p-5 space-y-2.5 flex-1 flex flex-col justify-center">
                    <div class="flex items-center justify-between text-xs font-semibold text-[#64748b]">
                        <span>Review Guru Produktif</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#0f172a] text-white">Endorsed</span>
                    </div>
                    <svg viewBox="0 0 180 42" class="w-full h-12" fill="none" aria-hidden="true">
                        <path d="M4 34 C 34 32, 54 14, 88 22 C 118 28, 142 10, 176 8" stroke="#dbeeff" stroke-width="2.4" stroke-linecap="round" />
                        <path d="M4 34 C 34 32, 54 14, 88 22 C 118 28, 142 10, 176 8" stroke="#0084f4" stroke-width="2.4" stroke-linecap="round" class="laser-path" />
                    </svg>
                    <p class="text-xs text-[#64748b]">Validasi khusus guru sesuai kompetensi jurusan</p>
                </div>
                <div class="rounded-2xl bg-white p-4 sm:p-5 border border-white shadow-2xs space-y-1.5">
                    <h3 class="text-base font-bold text-[#0f172a]">Validasi Guru &amp; UKK</h3>
                    <p class="text-xs text-[#64748b] leading-relaxed">
                        Guru produktif per jurusan memeriksa karya, memberikan catatan endorsement, dan memverifikasi sertifikat LSP P1/industri.
                    </p>
                </div>
            </article>
        </div>

        {{-- Step 3: Right Folder Tab --}}
        <div data-motion-item class="relative pt-6 transition-transform duration-300 hover:-translate-y-1.5">
            <div aria-hidden="true" class="hidden lg:block absolute top-0 right-0 h-6 w-[40%] rounded-tr-[26px] bg-[#bce5fe]"></div>
            <svg aria-hidden="true" viewBox="0 0 48 24" preserveAspectRatio="none" class="hidden lg:block absolute top-0 right-[40%] -mr-px h-6 w-12 text-[#bce5fe]" fill="currentColor">
                <path d="M48 0 C30 0, 24 24, 0 24 L48 24 Z" />
            </svg>
            <article class="bg-gradient-to-b from-[#bce5fe] via-[#d8f1ff] to-[#eef8ff] p-4 sm:p-5 flex flex-col justify-between gap-4 rounded-[26px] lg:rounded-tr-none min-h-[360px]">
                <div class="rounded-2xl bg-white/95 border border-white p-5 space-y-3 flex-1 flex flex-col justify-center">
                    <div class="flex items-center justify-between text-xs font-semibold text-[#64748b]">
                        <span>SKL Digital &amp; QR</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#f2f6fb] text-[#0084f4]">Terverifikasi</span>
                    </div>
                    <p class="text-sm font-bold text-[#0f172a]">Siap Ditelusuri HRD</p>
                    <div class="rounded-full bg-[#0f172a] text-white text-center py-2 text-xs font-semibold">
                        Data Kelulusan Terkunci Resmi
                    </div>
                </div>
                <div class="rounded-2xl bg-white p-4 sm:p-5 border border-white shadow-2xs space-y-1.5">
                    <h3 class="text-base font-bold text-[#0f172a]">Terbit SKL &amp; Profil Publik</h3>
                    <p class="text-xs text-[#64748b] leading-relaxed">
                        Tata Usaha menerbitkan SKL digital ber-QR resmi, sementara portofolio alumni yang lolos syarat UU PDP siap ditelusuri HRD.
                    </p>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- Section 6A: Sorotan Lulusan Terkurasi (100vh — 3-Card Sky-Blue Folder Layout) --}}
@if ($featuredAlumni->isNotEmpty())
<section data-motion-reveal class="lg:min-h-screen lg:flex lg:flex-col lg:justify-center max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-8">
    <div class="space-y-8">
        <div data-motion-item class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-2.5">
                <div class="inline-flex items-center gap-2">
                    <span class="inline-flex h-7 px-2.5 items-center justify-center rounded-lg bg-emerald-600 text-xs font-bold text-white tabular-nums">05</span>
                    <span class="inline-flex items-center rounded-lg bg-[#0084f4] px-3.5 py-1 text-[11px] font-semibold text-white">
                        Alumni Terkurasi
                    </span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-[3rem] font-bold tracking-[-0.03em] text-[#0f172a]">
                    Sorotan <span class="font-bold text-[#0084f4]">Lulusan Terkurasi</span>
                </h2>
                <p class="text-base text-[#64748b] mt-1.5">Rekam jejak alumni SMK Negeri 1 Nusantara di dunia kerja, studi lanjut, dan wirausaha.</p>
            </div>
            <x-ui.button :href="route('public.alumni.index')" variant="outline" size="lg">
                <span>Jelajahi Direktori Alumni</span>
                <i data-lucide="chevron-right" class="h-4 w-4"></i>
            </x-ui.button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-end">
            @foreach ($featuredAlumni->take(3) as $spotlight)
                @php
                    $isLeft = $loop->index === 0;
                    $isMiddle = $loop->index === 1;
                    $isRight = $loop->index === 2;
                @endphp
                <div data-motion-item class="relative {{ $isMiddle ? 'lg:mt-8' : 'pt-6' }} transition-transform duration-300 hover:-translate-y-1.5">
                    {{-- Raised Folder Tab (Left on Card 1, Right on Card 3) — C1-continuous S-curve --}}
                    @if ($isLeft)
                        <div aria-hidden="true" class="hidden lg:block absolute top-0 left-0 h-6 w-[40%] rounded-tl-[26px] bg-[#bce5fe]"></div>
                        <svg aria-hidden="true" viewBox="0 0 48 24" preserveAspectRatio="none" class="hidden lg:block absolute top-0 left-[40%] -ml-px h-6 w-12 text-[#bce5fe]" fill="currentColor">
                            <path d="M0 0 C18 0, 24 24, 48 24 L0 24 Z" />
                        </svg>
                    @elseif ($isRight)
                        <div aria-hidden="true" class="hidden lg:block absolute top-0 right-0 h-6 w-[40%] rounded-tr-[26px] bg-[#bce5fe]"></div>
                        <svg aria-hidden="true" viewBox="0 0 48 24" preserveAspectRatio="none" class="hidden lg:block absolute top-0 right-[40%] -mr-px h-6 w-12 text-[#bce5fe]" fill="currentColor">
                            <path d="M48 0 C30 0, 24 24, 0 24 L48 24 Z" />
                        </svg>
                    @endif

                    <article class="bg-gradient-to-b from-[#bce5fe] via-[#d8f1ff] to-[#eef8ff] p-4 sm:p-5 flex flex-col justify-between gap-4 {{ $isLeft ? 'rounded-[26px] lg:rounded-tl-none' : ($isRight ? 'rounded-[26px] lg:rounded-tr-none' : 'rounded-[26px]') }} {{ $isMiddle ? 'min-h-[340px]' : 'min-h-[380px]' }}">
                        {{-- Top Preview UI Card --}}
                        <div class="rounded-2xl bg-white/95 border border-white p-4 sm:p-5 shadow-2xs space-y-3 flex-1 flex flex-col justify-center">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#0084f4]">{{ $spotlight['major_code'] }} &middot; {{ $spotlight['cohort_year'] }}</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#f2f6fb] text-[11px] font-semibold text-[#0f172a]">
                                    {{ $spotlight['career_status_label'] }}
                                </span>
                            </div>

                            @if ($isLeft)
                                <div class="space-y-2 pt-1">
                                    <div class="rounded-xl bg-[#f2f6fb] px-3.5 py-2.5 text-xs font-semibold text-[#0f172a] truncate">
                                        {{ $spotlight['headline'] ?: $spotlight['major_name'] }}
                                    </div>
                                    <div class="rounded-xl bg-[#f2f6fb] px-3.5 py-2.5 text-xs text-[#64748b] truncate">
                                        {{ $spotlight['current_company_or_campus'] ?: 'Siap berkarya di industri' }}
                                    </div>
                                </div>
                            @elseif ($isMiddle)
                                <div class="space-y-2 pt-1">
                                    <div class="rounded-xl bg-[#f2f6fb] px-3.5 py-2.5 flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-[#0f172a] truncate">{{ $spotlight['current_company_or_campus'] ?: $spotlight['major_name'] }}</span>
                                        <i data-lucide="award" class="h-3.5 w-3.5 text-[#0084f4] shrink-0"></i>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach (array_slice($spotlight['skills'], 0, 3) as $skill)
                                            <span class="px-2.5 py-1 rounded-lg bg-[#f2f6fb] text-[11px] font-medium text-[#0f172a]">{{ $skill['name'] }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="space-y-1.5 pt-1">
                                    <p class="text-xl sm:text-2xl font-bold text-[#0f172a] tracking-tight leading-snug">
                                        {{ $spotlight['current_company_or_campus'] ?: $spotlight['major_code'] }}
                                    </p>
                                    <p class="text-xs font-semibold text-[#0084f4]">
                                        {{ $spotlight['headline'] ?: 'Lulusan Terverifikasi' }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- Bottom White Caption Card --}}
                        <div class="rounded-2xl bg-white p-4 sm:p-5 border border-white shadow-xs space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-base font-bold text-[#0f172a] truncate">{{ $spotlight['name'] }}</h3>
                                <a href="{{ route('public.alumni.show', $spotlight['public_slug']) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#0084f4] hover:text-[#0267c1] shrink-0">
                                    <span>Profil</span>
                                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                                </a>
                            </div>
                            <p class="text-xs text-[#64748b] line-clamp-2 leading-relaxed">
                                {{ $spotlight['headline'] ?: 'Lulusan terverifikasi '.$spotlight['major_name'].' angkatan '.$spotlight['cohort_year'].'.' }}
                            </p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Section 6B: Etalase Karya Tervalidasi Guru (100vh) --}}
<section data-motion-reveal class="lg:min-h-screen lg:flex lg:flex-col lg:justify-center max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-8">
    <div class="space-y-8">
        <div data-motion-item class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-2.5">
                <div class="inline-flex items-center gap-2">
                    <span class="inline-flex h-7 px-2.5 items-center justify-center rounded-lg bg-emerald-600 text-xs font-bold text-white tabular-nums">06</span>
                    <span class="inline-flex items-center rounded-lg bg-[#0084f4] px-3.5 py-1 text-[11px] font-semibold text-white">
                        Portofolio Siswa
                    </span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-[3rem] font-bold tracking-[-0.03em] text-[#0f172a]">
                    Etalase Karya <span class="font-bold text-[#0084f4]">Tervalidasi Guru</span>
                </h2>
                <p class="mt-1.5 text-base text-[#64748b]">Studi kasus proyek kelas, PKL industri, dan uji kompetensi keahlian.</p>
            </div>
            <x-ui.button :href="route('public.karya.index')" variant="outline" size="lg">
                <span>Lihat Semua Karya</span>
                <i data-lucide="chevron-right" class="h-4 w-4"></i>
            </x-ui.button>
        </div>

        @if ($featuredWorks->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($featuredWorks as $work)
                    @include('public.partials.work-card', ['work' => $work])
                @endforeach
            </div>
        @else
            <x-ui.card variant="ice" padding="lg" class="text-center text-sm text-[#64748b]">
                Belum ada karya siswa yang dipublikasikan.
            </x-ui.card>
        @endif
    </div>
</section>

{{-- Section 7: FAQ Accordion Alpine.js (100vh — 1:1 Reference Card) --}}
@php
    $faqs = [
        [
            'q' => 'Bagaimana cara memeriksa kelulusan dan mengunduh SKL Digital?',
            'a' => 'Buka halaman Cek Kelulusan, lalu masukkan NISN (10 digit), PIN akses 6-digit dari Tata Usaha, dan tanggal lahir sesuai data sekolah. Layanan aktif sesuai jadwal rilis resmi Tata Usaha.',
        ],
        [
            'q' => 'Apakah tim HRD dapat memverifikasi keaslian SKL tanpa melihat data pribadi siswa?',
            'a' => 'Ya. Setiap SKL Digital memiliki QR Code dan kode ULID 26-karakter yang mengarah ke halaman verifikasi HRD. Halaman tersebut hanya menampilkan nama, jurusan, status lulus, nomor SKL, dan sertifikat terverifikasi tanpa NISN atau tanggal lahir.',
        ],
        [
            'q' => 'Apa syarat agar profil siswa atau alumni tampil di direktori publik & Google?',
            'a' => 'Profil harus diatur Publik, memiliki persetujuan orang tua/wali (UU PDP), bio minimal 100 kata, minimal 1 karya disetujui guru dengan narasi minimal 120 kata, serta memiliki catatan endorsement guru atau sertifikat terverifikasi.',
        ],
        [
            'q' => 'Bagaimana alumni mengakses portal setelah email sekolah dinonaktifkan?',
            'a' => 'Alumni wajib menautkan email pribadi aktif pada saat login pertama setelah kelulusan sehingga tetap dapat masuk portal, memperbarui status karir tracer study, dan menambah karya mandiri.',
        ],
        [
            'q' => 'Apakah karya dan sertifikat yang sudah dikunci sekolah masih bisa diubah?',
            'a' => 'Catatan resmi sekolah (status kelulusan, nomor SKL, karya sekolah yang sudah disetujui, dan sertifikat terverifikasi) bersifat permanen setelah batch kelulusan dikunci. Alumni tetap dapat memperbarui bio, status karir, dan menambah karya mandiri.',
        ],
    ];
@endphp

<section data-motion-reveal class="lg:min-h-screen lg:flex lg:flex-col lg:justify-center max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-8" x-data="{ openFaq: 1 }">
    <div class="rounded-[32px] sm:rounded-[36px] bg-[#f4f7fb] border border-slate-200/80 p-4 sm:p-6">
        <div class="rounded-[24px] sm:rounded-[28px] bg-white border border-slate-200/70 p-6 sm:p-10 lg:p-12 shadow-2xs">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
            {{-- Left Column: Top Title + Bottom Contact CTA --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-10">
                <div data-motion-item class="space-y-4">
                    <div class="inline-flex items-center gap-2">
                        <span class="inline-flex h-7 px-2.5 items-center justify-center rounded-lg bg-emerald-600 text-xs font-bold text-white tabular-nums">07</span>
                        <span class="inline-flex items-center gap-2 rounded-lg bg-[#0084f4] px-3.5 py-1 text-xs font-semibold text-white">
                            <span>FAQ</span>
                        </span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl lg:text-[2.85rem] font-bold tracking-[-0.03em] leading-[1.1] text-[#0f172a]">
                        Pertanyaan yang <br><span class="text-[#0084f4]">Sering Diajukan</span>
                    </h2>
                </div>

                <div data-motion-item class="space-y-3">
                    <h3 class="text-base font-bold text-[#0f172a]">Masih ada pertanyaan?</h3>
                    <p class="text-sm text-[#64748b] leading-relaxed max-w-xs">
                        Hubungi Tata Usaha sekolah untuk bantuan akses NISN, PIN kelulusan, atau verifikasi SKL.
                    </p>
                    <div class="pt-1">
                        <x-ui.button href="mailto:tu@smkn1.sch.id" variant="primary" size="lg" class="rounded-xl" data-motion-press>
                            <span>Hubungi Tata Usaha</span>
                        </x-ui.button>
                    </div>
                </div>
            </div>

            {{-- Right Column: 01..05 Numbered Soft Accordion --}}
            <div class="lg:col-span-7 space-y-3">
                @foreach ($faqs as $idx => $faq)
                    <div data-motion-item
                        :class="openFaq === {{ $idx }} ? 'bg-white border-[#0084f4]/45 shadow-xs' : 'bg-[#f8fafc] border-slate-200/75 hover:border-slate-300'"
                        class="rounded-2xl border overflow-hidden transition-colors duration-200">
                        <button type="button"
                            @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                            :aria-expanded="(openFaq === {{ $idx }}).toString()"
                            aria-controls="faq-panel-{{ $idx }}"
                            class="w-full px-5 sm:px-6 py-4 sm:py-5 flex items-center justify-between gap-4 text-left cursor-pointer">
                            <div class="flex items-center gap-3.5">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-600 text-xs font-bold text-white tabular-nums shrink-0">
                                    {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-sm sm:text-base font-bold text-[#0f172a] leading-snug">
                                    {{ $faq['q'] }}
                                </span>
                            </div>
                            <span class="text-xl font-medium text-[#0f172a] shrink-0 leading-none select-none"
                                x-text="openFaq === {{ $idx }} ? '−' : '+'">+</span>
                        </button>
                        <div id="faq-panel-{{ $idx }}" x-show="openFaq === {{ $idx }}" x-cloak
                            class="pl-15 sm:pl-[4.25rem] pr-6 pb-5 text-sm text-[#64748b] leading-relaxed">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
            </div>
        </div>
    </div>
</section>
@endsection

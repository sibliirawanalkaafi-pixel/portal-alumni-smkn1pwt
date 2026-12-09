@extends('layouts.app')

@section('title', 'SMK Negeri 1 Purwokerto Ã¢â‚¬â€ Portal Kelulusan, Karya & Direktori Alumni')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="Portal resmi SMK Negeri 1 Purwokerto untuk cek kelulusan SKL digital, verifikasi kredensial HRD, etalase karya siswa, dan direktori alumni terverifikasi.">
    <link rel="canonical" href="{{ url('/') }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('hero_header')
<div class="w-full bg-white border-b border-slate-300">
    <section class="max-w-[1360px] mx-auto border-x border-slate-300 bg-white lg:min-h-screen flex flex-col justify-between" x-data="{ mobileNav: false }">
        {{-- Top Kotak Navbar --}}
        <header class="border-b border-slate-300 px-5 sm:px-8 h-16 flex items-center justify-between gap-4 shrink-0">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 text-[#0f172a] font-bold tracking-tight text-sm sm:text-base shrink-0">
                <img src="{{ asset('images/logo-smkn1-purwokerto.png') }}" alt="Logo SMK Negeri 1 Purwokerto" class="h-9 w-9 object-contain shrink-0">
                <span>SMK Negeri 1 Purwokerto</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 text-xs font-semibold text-[#64748b]">
                <a href="{{ url('/') }}" class="px-3 py-1.5 text-[#0084f4] bg-[#f2f6fb] transition">Beranda</a>
                <a href="#jurusan" class="px-3 py-1.5 hover:text-[#0f172a] transition">Jurusan</a>
                <a href="{{ route('public.karya.index') }}" class="px-3 py-1.5 hover:text-[#0f172a] transition">Karya</a>
                <a href="{{ route('public.alumni.index') }}" class="px-3 py-1.5 hover:text-[#0f172a] transition">Alumni</a>
                <a href="{{ route('public.pengumuman.index') }}" class="px-3 py-1.5 hover:text-[#0f172a] transition">Pengumuman</a>
                <a href="{{ route('cek-kelulusan.show') }}" class="px-3 py-1.5 hover:text-[#0f172a] transition">Cek Kelulusan</a>
            </nav>

            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    @php $user = auth()->user(); @endphp
                    <a href="{{ $user->isAdmin() ? route('admin.dashboard') : ($user->isTeacher() ? route('teacher.dashboard') : route('portal.dashboard')) }}"
                        data-motion-press
                        class="inline-flex items-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2 text-xs font-semibold transition">
                        <i data-lucide="graduation-cap" class="h-3.5 w-3.5"></i>
                        <span>Portal Saya</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        data-motion-press
                        class="inline-flex items-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2 text-xs font-semibold transition">
                        <i data-lucide="log-in" class="h-3.5 w-3.5"></i>
                        <span>Masuk Portal</span>
                    </a>
                @endauth

                <button type="button"
                    @click="mobileNav = !mobileNav"
                    :aria-expanded="mobileNav.toString()"
                    aria-controls="hero-mobile-nav"
                    aria-label="Toggle menu navigasi"
                    class="lg:hidden inline-flex h-9 w-9 items-center justify-center border border-slate-300 text-[#0f172a] hover:bg-slate-50 transition cursor-pointer">
                    <span x-show="!mobileNav"><i data-lucide="menu" class="h-4 w-4"></i></span>
                    <span x-show="mobileNav" x-cloak><i data-lucide="x" class="h-4 w-4"></i></span>
                </button>
            </div>
        </header>

        {{-- Mobile Drawer --}}
        <div id="hero-mobile-nav"
            x-show="mobileNav"
            x-cloak
            @keydown.escape.window="mobileNav = false"
            class="lg:hidden border-b border-slate-300 bg-[#fafbfc] p-3">
            <nav aria-label="Menu mobile" class="flex flex-col gap-1 text-xs font-semibold text-[#0f172a]">
                <a href="{{ url('/') }}" @click="mobileNav = false" class="px-3 py-2 bg-white text-[#0084f4]">Beranda</a>
                <a href="#jurusan" @click="mobileNav = false" class="px-3 py-2 hover:bg-white">Jurusan</a>
                <a href="{{ route('public.karya.index') }}" @click="mobileNav = false" class="px-3 py-2 hover:bg-white">Karya</a>
                <a href="{{ route('public.alumni.index') }}" @click="mobileNav = false" class="px-3 py-2 hover:bg-white">Alumni</a>
                <a href="{{ route('public.pengumuman.index') }}" @click="mobileNav = false" class="px-3 py-2 hover:bg-white">Pengumuman</a>
                <a href="{{ route('cek-kelulusan.show') }}" @click="mobileNav = false" class="px-3 py-2 hover:bg-white">Cek Kelulusan</a>
            </nav>
        </div>

        {{-- Main GitHub Kotak-Kotak Hero Grid (Fills remaining 100vh) --}}
        <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
            {{-- Left Cell: Headline + CTAs --}}
            <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 flex flex-col justify-center space-y-6">
                <p data-motion-hero class="text-xs uppercase tracking-wider text-[#0084f4] font-semibold">
                    SMK Negeri 1 Purwokerto // NPSN 20219312
                </p>

                <h1 data-motion-hero class="text-4xl sm:text-5xl lg:text-[3.75rem] font-bold tracking-[-0.035em] leading-[1.05] text-[#0f172a]">
                    Karya Teruji,<br>
                    Lulusan Siap Kerja.
                </h1>

                <p data-motion-hero class="text-sm sm:text-base text-[#64748b] max-w-xl leading-relaxed">
                    Portofolio siswa tervalidasi guru produktif, SKL digital ber-QR resmi, dan direktori alumni terverifikasi dalam satu portal sekolah.
                </p>

                <div data-motion-hero class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('cek-kelulusan.show') }}" data-motion-press
                        class="inline-flex items-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-6 py-3.5 text-xs sm:text-sm font-semibold transition">
                        <i data-lucide="file-check-2" class="h-4 w-4"></i>
                        <span>Cek Kelulusan Resmi</span>
                    </a>
                    <a href="{{ route('public.karya.index') }}" data-motion-press
                        class="inline-flex items-center gap-2 border border-slate-300 bg-white hover:border-[#0084f4] hover:text-[#0084f4] text-[#0f172a] px-6 py-3.5 text-xs sm:text-sm font-semibold transition">
                        <i data-lucide="book-open" class="h-4 w-4"></i>
                        <span>Jelajahi Karya</span>
                    </a>
                </div>
            </div>

            {{-- Right Cell: Stacked Kotak-Kotak Metrics & Live Switcher --}}
            <div class="lg:col-span-5 divide-y divide-slate-300 bg-[#fafbfc] flex flex-col justify-between" x-data="{ tab: 'skl' }">
                {{-- Top Stat Cell --}}
                <div data-motion-card class="flex-1 p-7 sm:p-8 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-[#64748b]">Serapan Lulusan</p>
                        <p class="mt-1.5 text-3xl sm:text-4xl font-bold text-[#16a34a] tabular-nums tracking-tight">
                            {{ $schoolStats['tracer_absorbed_count'] }}/{{ max($schoolStats['alumni_count'], 1) }}
                        </p>
                        <p class="text-xs text-[#64748b] mt-1">Bekerja, kuliah &amp; wirausaha</p>
                    </div>
                    <div class="text-right text-xs text-[#0f172a]">
                        <p class="font-bold text-xl tabular-nums">{{ $schoolStats['works_count'] }}</p>
                        <p class="text-[#64748b]">karya tervalidasi</p>
                    </div>
                </div>

                {{-- Middle Interactive Portal Cell --}}
                <div data-motion-card class="flex-1 p-7 sm:p-8 bg-white flex flex-col justify-center space-y-4">
                    <div class="grid grid-cols-3 border border-slate-300 divide-x divide-slate-300 text-xs font-semibold">
                        <button type="button" @click="tab = 'skl'"
                            :class="tab === 'skl' ? 'bg-[#0f172a] text-white' : 'bg-white text-[#64748b] hover:text-[#0f172a]'"
                            class="py-2 px-2 transition cursor-pointer">SKL Digital</button>
                        <button type="button" @click="tab = 'karya'"
                            :class="tab === 'karya' ? 'bg-[#0f172a] text-white' : 'bg-white text-[#64748b] hover:text-[#0f172a]'"
                            class="py-2 px-2 transition cursor-pointer">Logbook</button>
                        <button type="button" @click="tab = 'hrd'"
                            :class="tab === 'hrd' ? 'bg-[#0f172a] text-white' : 'bg-white text-[#64748b] hover:text-[#0f172a]'"
                            class="py-2 px-2 transition cursor-pointer">QR HRD</button>
                    </div>

                    <div x-show="tab === 'skl'" class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] text-[#0084f4] font-semibold">Gerbang NISN &amp; PIN</p>
                            <p class="text-sm sm:text-base font-bold text-[#0f172a]">SKL Digital Terenkripsi</p>
                        </div>
                        <a href="{{ route('cek-kelulusan.show') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] hover:border-[#0084f4] hover:bg-[#0084f4] hover:text-white transition shrink-0" aria-label="Buka Cek SKL">
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </a>
                    </div>

                    <div x-show="tab === 'karya'" x-cloak class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] text-[#16a34a] font-semibold">Validasi Guru Produktif</p>
                            <p class="text-sm sm:text-base font-bold text-[#0f172a]">{{ $schoolStats['works_count'] }} Karya Terkurasi</p>
                        </div>
                        <a href="{{ route('public.karya.index') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] hover:border-[#0084f4] hover:bg-[#0084f4] hover:text-white transition shrink-0" aria-label="Buka Etalase Karya">
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </a>
                    </div>

                    <div x-show="tab === 'hrd'" x-cloak class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] text-[#0084f4] font-semibold">Tanpa PII &middot; UU PDP</p>
                            <p class="text-sm sm:text-base font-bold text-[#0f172a]">Verifikasi 26-ULID</p>
                        </div>
                        <a href="{{ route('verify.lookup') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] hover:border-[#0084f4] hover:bg-[#0084f4] hover:text-white transition shrink-0" aria-label="Mulai Verifikasi HRD">
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                {{-- Bottom Latest Work Cell --}}
                <div data-motion-card class="flex-1 p-7 sm:p-8 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-[11px] uppercase tracking-wider text-[#64748b]">Logbook Karya Terbaru</p>
                        <p class="mt-1 text-sm sm:text-base font-bold text-[#0f172a] truncate">
                            {{ $featuredWorks->first()['title'] ?? 'Portofolio Siswa' }}
                        </p>
                    </div>
                    <a href="{{ route('public.karya.index') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] hover:border-[#0084f4] hover:bg-[#0084f4] hover:text-white transition shrink-0" aria-label="Lihat Galeri Karya">
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- GitHub Multi-Color Segmented Bar --}}
        <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full shrink-0">
            <span class="bg-slate-300"></span>
            <span class="bg-[#0084f4]"></span>
            <span class="bg-pink-400"></span>
            <span class="bg-violet-400"></span>
            <span class="bg-[#16a34a]"></span>
            <span class="bg-amber-400"></span>
        </div>
    </section>
</div>
@endsection

@section('content')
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

<div class="bg-white">
    {{-- SECTION 2 (100vh): Full-Bleed Border + Ruler Ticks + Profil & Jurusan (#jurusan) --}}
    <div class="w-full border-b border-slate-300">
        <section id="jurusan" data-motion-reveal class="max-w-[1360px] mx-auto border-x border-slate-300 lg:min-h-screen flex flex-col justify-between">
            <div class="px-8 sm:px-12 py-5 border-b border-slate-300 flex items-center justify-between bg-[#fafbfc] shrink-0">
                <span class="text-xs font-bold text-[#0084f4]">01 / PROFIL &amp; KOMPETENSI KEAHLIAN</span>
                <span class="text-xs text-[#64748b]">NPSN 20219312</span>
            </div>

            <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
                <div data-motion-item class="lg:col-span-7 p-8 sm:p-12 lg:p-14 flex flex-col justify-center gap-6">
                    <p class="text-2xl sm:text-3xl lg:text-[2.15rem] font-semibold tracking-tight leading-[1.3] text-[#0f172a]">
                        &ldquo;SMK Negeri 1 Purwokerto membekali lulusan dengan kompetensi keahlian terukur dan bukti karya nyata yang siap ditelusuri industri.&rdquo;
                    </p>
                    <p class="text-xs sm:text-sm text-[#64748b]">
                        <strong class="text-[#0f172a]">Drs. H. Ahmad Fauzan, M.Pd.</strong> &mdash; Kepala SMK Negeri 1 Purwokerto
                    </p>
                </div>

                <div data-motion-item class="lg:col-span-5 p-8 sm:p-12 lg:p-14 flex flex-col justify-center bg-[#fafbfc] space-y-3">
                    <p data-motion-count="100" data-motion-suffix="%" class="text-5xl sm:text-6xl font-bold tracking-tight text-[#16a34a] tabular-nums">100%</p>
                    <p class="text-xs sm:text-sm text-[#64748b]">
                        Karya &amp; SKL terverifikasi guru produktif &amp; LSP P1
                    </p>
                    <p class="pt-3 border-t border-slate-300 text-xs sm:text-sm text-[#0f172a]">
                        {{ $schoolStats['tracer_absorbed_count'] }}/{{ max($schoolStats['alumni_count'], 1) }} alumni terserap ({{ $schoolStats['working_count'] }} bekerja, {{ $schoolStats['studying_count'] }} kuliah, {{ $schoolStats['entrepreneur_count'] }} wirausaha)
                    </p>
                </div>
            </div>

            <div class="border-t border-slate-300 grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 divide-x divide-slate-300 shrink-0">
                @foreach ($majors as $major)
                    <a data-motion-item href="{{ route('public.jurusan.show', $major->slug) }}"
                        class="group p-6 sm:p-8 hover:bg-[#fafbfc] transition flex flex-col justify-between gap-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#0084f4]">{{ $major->code }}</span>
                            <span class="text-[11px] text-[#64748b] tabular-nums">{{ $major->student_profiles_count }} alumni</span>
                        </div>
                        <p class="text-sm sm:text-base font-semibold text-[#0f172a] group-hover:text-[#0084f4] transition leading-snug">
                            {{ $major->name }}
                        </p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>

    {{-- SECTION 3 (100vh): Full-Bleed Border + Ruler Ticks + Etalase Karya Tervalidasi --}}
    <div class="w-full border-b border-slate-300">
        <section data-motion-reveal class="max-w-[1360px] mx-auto border-x border-slate-300 lg:min-h-screen flex flex-col justify-between">
            <div>
                <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full">
                    <span class="bg-slate-300"></span>
                    <span class="bg-[#0084f4]"></span>
                    <span class="bg-pink-400"></span>
                    <span class="bg-violet-400"></span>
                    <span class="bg-[#16a34a]"></span>
                    <span class="bg-amber-400"></span>
                </div>

                <div class="px-8 sm:px-12 py-8 border-b border-slate-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#fafbfc]">
                    <div>
                        <p class="text-xs font-bold text-[#0084f4]">02 / ETALASE KARYA TERVALIDASI</p>
                        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0f172a] mt-1">Portofolio Proyek, PKL &amp; UKK</h2>
                    </div>
                    <a href="{{ route('public.karya.index') }}" class="inline-flex items-center gap-1.5 border border-slate-300 bg-white hover:border-[#0084f4] hover:text-[#0084f4] px-4 py-2 text-xs font-semibold text-[#0f172a] transition">
                        <span>Lihat semua karya ({{ $schoolStats['works_count'] }})</span>
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>

            <div class="flex-1 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-slate-300">
                @forelse ($featuredWorks as $work)
                    <article data-motion-item class="group p-8 sm:p-12 flex flex-col justify-between gap-8 hover:bg-[#fafbfc] transition">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-2 text-xs text-[#64748b]">
                                <span class="font-bold text-[#0f172a]">{{ $work['major_code'] }} &middot; {{ $work['category_label'] }}</span>
                                <span>{{ $work['cohort_year'] }}</span>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-semibold text-[#0f172a] leading-snug">
                                <a href="{{ route('public.karya.show', $work['slug']) }}" class="group-hover:text-[#0084f4] transition">
                                    {{ $work['title'] }}
                                </a>
                            </h3>
                            @if ($work['outcome_excerpt'])
                                <p class="text-xs sm:text-sm text-[#64748b] leading-relaxed line-clamp-4">{{ $work['outcome_excerpt'] }}</p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-4 border-t border-slate-300">
                            <a href="{{ route('public.karya.show', $work['slug']) }}" aria-label="Baca {{ $work['title'] }}"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] group-hover:border-[#0084f4] group-hover:bg-[#0084f4] group-hover:text-white transition">
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </a>
                            <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="text-xs font-semibold text-[#64748b] hover:text-[#0f172a] truncate transition">
                                {{ $work['owner_name'] }}
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full p-12 flex items-center justify-center text-sm text-[#64748b]">
                        Belum ada karya siswa yang dipublikasikan.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- SECTION 4 (100vh): Full-Bleed Border + Ruler Ticks + Verifikasi HRD & Pengumuman --}}
    <div class="w-full border-b border-slate-300">
        <section data-motion-reveal class="max-w-[1360px] mx-auto border-x border-slate-300 lg:min-h-screen flex flex-col">
            <div class="px-8 sm:px-12 py-5 border-b border-slate-300 flex items-center justify-between bg-[#fafbfc] shrink-0">
                <span class="text-xs font-bold text-[#0084f4]">03 / LAYANAN HRD &amp; PENGUMUMAN RESMI</span>
                <a href="{{ route('public.pengumuman.index') }}" class="text-xs font-semibold text-[#0084f4] hover:underline">Semua Pengumuman</a>
            </div>

            <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
                <div data-motion-item class="lg:col-span-4 p-8 sm:p-12 bg-[#0f172a] text-white flex flex-col justify-between gap-8">
                    <div class="space-y-3">
                        <span class="text-[11px] uppercase tracking-wider text-sky-300">Layanan HRD &middot; Tanpa PII</span>
                        <h2 class="text-2xl font-bold leading-snug">Verifikasi SKL Digital</h2>
                        <p class="text-xs sm:text-sm text-white/75 leading-relaxed">
                            Masukkan kode ULID 26-karakter di bawah QR Code SKL untuk memastikan keaslian kelulusan siswa tanpa membuka data pribadi.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('verify.lookup.submit') }}" class="space-y-3">
                        @csrf
                        <label for="home_verification_code" class="sr-only">Kode Verifikasi SKL</label>
                        <input id="home_verification_code" type="text" name="verification_code" maxlength="40" required
                            placeholder="Kode ULID 26 karakter"
                            class="w-full border border-white/20 bg-white/10 px-4 py-3 text-xs text-white placeholder:text-white/50 focus:border-sky-400 focus:outline-none">
                        <button type="submit" data-motion-press
                            class="w-full bg-[#0084f4] hover:bg-[#0267c1] text-white py-3 px-4 text-xs font-semibold transition cursor-pointer">
                            Verifikasi Sekarang
                        </button>
                    </form>
                </div>

                <div data-motion-item class="lg:col-span-8 divide-y divide-slate-300 flex flex-col justify-between">
                    @forelse ($announcements->take(3) as $item)
                        <article class="group flex-1 px-8 sm:px-12 py-7 flex items-center justify-between gap-4 hover:bg-[#fafbfc] transition">
                            <div class="space-y-1.5 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="font-semibold text-[#0084f4]">{{ $item->category->label() }}</span>
                                    <span class="text-[#94a3b8]">&middot; {{ $item->published_at?->format('d M Y') }}</span>
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-[#0f172a] leading-snug">
                                    <a href="{{ route('public.pengumuman.show', $item->slug) }}" class="group-hover:text-[#0084f4] transition">
                                        {{ $item->title }}
                                    </a>
                                </h3>
                                <p class="text-xs sm:text-sm text-[#64748b] line-clamp-2">{{ $item->summary }}</p>
                            </div>
                            <a href="{{ route('public.pengumuman.show', $item->slug) }}" aria-label="Baca {{ $item->title }}"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] group-hover:border-[#0084f4] group-hover:bg-[#0084f4] group-hover:text-white transition shrink-0">
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </a>
                        </article>
                    @empty
                        <div class="p-12 flex-1 flex items-center justify-center text-sm text-[#64748b]">
                            Belum ada pengumuman sekolah yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>

    {{-- SECTION 5 (100vh): Full-Bleed Border + Ruler Ticks + Alur Kerja & Sorotan Alumni --}}
    <div class="w-full border-b border-slate-300">
        <section data-motion-reveal class="max-w-[1360px] mx-auto border-x border-slate-300 lg:min-h-screen flex flex-col justify-between">
            <div class="px-8 sm:px-12 py-6 border-b border-slate-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#fafbfc] shrink-0">
                <div>
                    <span class="text-xs font-bold text-[#0084f4]">04 / ALUR KARIER &amp; ALUMNI TERKURASI</span>
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0f172a] mt-1">Dari Logbook Siswa hingga Direktori Alumni</h2>
                </div>
                <a href="{{ route('public.alumni.index') }}" class="inline-flex items-center gap-1.5 border border-slate-300 bg-white hover:border-[#0084f4] hover:text-[#0084f4] px-4 py-2 text-xs font-semibold text-[#0f172a] transition">
                    <span>Jelajahi Direktori Alumni</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>

            {{-- Top 3 Workflow Steps --}}
            <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-slate-300 border-b border-slate-300">
                <div data-motion-item class="p-8 sm:p-10 space-y-2">
                    <span class="text-xs font-bold text-[#0084f4]">01 / LOGBOOK XI&ndash;XII</span>
                    <h3 class="text-base font-bold text-[#0f172a]">Catat Karya Sejak XI</h3>
                    <p class="text-xs sm:text-sm text-[#64748b] leading-relaxed">Siswa mendokumentasikan proyek praktik, laporan PKL, serta sertifikat keahlian pada logbook pribadi.</p>
                </div>
                <div data-motion-item class="p-8 sm:p-10 space-y-2">
                    <span class="text-xs font-bold text-[#0084f4]">02 / VALIDASI GURU</span>
                    <h3 class="text-base font-bold text-[#0f172a]">Validasi Guru &amp; UKK</h3>
                    <p class="text-xs sm:text-sm text-[#64748b] leading-relaxed">Guru produktif per jurusan memeriksa karya, memberi endorsement, dan memverifikasi sertifikat LSP P1.</p>
                </div>
                <div data-motion-item class="p-8 sm:p-10 space-y-2">
                    <span class="text-xs font-bold text-[#0084f4]">03 / SKL &amp; DIREKTORI</span>
                    <h3 class="text-base font-bold text-[#0f172a]">Terbit SKL &amp; Profil Publik</h3>
                    <p class="text-xs sm:text-sm text-[#64748b] leading-relaxed">Tata Usaha menerbitkan SKL digital ber-QR resmi sementara portofolio alumni siap ditelusuri HRD.</p>
                </div>
            </div>

            {{-- Bottom 3 Curated Alumni Spotlights --}}
            <div class="flex-1 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-slate-300">
                @forelse ($featuredAlumni->take(3) as $spotlight)
                    <article data-motion-item class="group p-8 sm:p-10 flex flex-col justify-between gap-6 hover:bg-[#fafbfc] transition">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-[#0084f4]">{{ $spotlight['major_code'] }} &middot; {{ $spotlight['cohort_year'] }}</span>
                                <span class="text-[#64748b]">{{ $spotlight['career_status_label'] }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#0f172a]">
                                <a href="{{ route('public.alumni.show', $spotlight['public_slug']) }}" class="group-hover:text-[#0084f4] transition">
                                    {{ $spotlight['name'] }}
                                </a>
                            </h3>
                            <p class="text-xs sm:text-sm text-[#64748b] leading-relaxed">
                                {{ $spotlight['headline'] ?: $spotlight['major_name'] }}
                                @if ($spotlight['current_company_or_campus'])
                                    &mdash; <strong class="text-[#0f172a]">{{ $spotlight['current_company_or_campus'] }}</strong>
                                @endif
                            </p>
                        </div>

                        <a href="{{ route('public.alumni.show', $spotlight['public_slug']) }}"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] group-hover:border-[#0084f4] group-hover:bg-[#0084f4] group-hover:text-white transition">
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </a>
                    </article>
                @empty
                    <div class="col-span-full p-10 flex items-center justify-center text-sm text-[#64748b]">
                        Belum ada profil alumni terkurasi.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- SECTION 6 (100vh): Full-Bleed Border + Ruler Ticks + FAQ --}}
    <div class="w-full border-b border-slate-300">
        <section data-motion-reveal class="max-w-[1360px] mx-auto border-x border-slate-300 lg:min-h-screen flex flex-col justify-center" x-data="{ openFaq: 0 }">
            <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
                <div data-motion-item class="lg:col-span-5 p-8 sm:p-12 lg:p-14 flex flex-col justify-between gap-8 bg-[#fafbfc]">
                    <div class="space-y-3">
                        <span class="text-xs font-bold text-[#0084f4]">05 / FAQ</span>
                        <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-[#0f172a] leading-tight">
                            Pertanyaan yang Sering Diajukan
                        </h2>
                        <p class="text-sm text-[#64748b] leading-relaxed">
                            Hubungi Tata Usaha sekolah untuk bantuan akses NISN, PIN kelulusan, atau verifikasi SKL.
                        </p>
                    </div>
                    <div>
                        <a href="mailto:tu@smkn1.sch.id" class="inline-flex items-center gap-2 border border-slate-300 bg-white hover:border-[#0084f4] hover:text-[#0084f4] px-5 py-3 text-xs font-semibold text-[#0f172a] transition">
                            <span>Hubungi Tata Usaha</span>
                            <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 divide-y divide-slate-300 flex flex-col justify-center">
                    @foreach ($faqs as $idx => $faq)
                        <div data-motion-item class="bg-white">
                            <button type="button"
                                @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                                :aria-expanded="(openFaq === {{ $idx }}).toString()"
                                aria-controls="faq-panel-{{ $idx }}"
                                class="w-full px-8 py-6 flex items-center justify-between gap-4 text-left hover:bg-[#fafbfc] transition cursor-pointer">
                                <div class="flex items-center gap-3.5">
                                    <span class="text-xs font-bold text-[#0084f4]">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-sm sm:text-base font-semibold text-[#0f172a]">{{ $faq['q'] }}</span>
                                </div>
                                <span class="text-lg font-medium text-[#64748b] shrink-0" x-text="openFaq === {{ $idx }} ? 'Ã¢Ë†â€™' : '+'">+</span>
                            </button>
                            <div id="faq-panel-{{ $idx }}" x-show="openFaq === {{ $idx }}" x-cloak
                                class="px-8 pb-6 pl-16 text-xs sm:text-sm text-[#64748b] leading-relaxed">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

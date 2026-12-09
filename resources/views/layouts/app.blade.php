<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Portal Alumni SMK'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @yield('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('jsonld')
</head>
<body class="min-h-screen bg-white text-[#0f172a] antialiased flex flex-col">
    @hasSection('hero_header')
        @yield('hero_header')
    @else
        <header x-data="{ mobileOpen: false }" class="bg-white/95 backdrop-blur border-b border-slate-200/75 sticky top-0 z-30">
            <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-bold text-[#0f172a] text-sm sm:text-base tracking-tight shrink-0">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#0084f4] text-white text-xs font-bold">
                        S1
                    </span>
                    <span>SMK Nusantara</span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 rounded-full bg-[#f2f6fb] border border-slate-200/75 p-1 text-xs font-semibold text-[#64748b]">
                    <a href="{{ url('/') }}"
                        class="px-3 py-1.5 rounded-full transition {{ request()->is('/') ? 'bg-white text-[#0084f4] shadow-xs' : 'hover:text-[#0f172a]' }}">
                        Beranda
                    </a>
                    <a href="{{ url('/#jurusan') }}"
                        class="px-3 py-1.5 rounded-full transition {{ request()->is('jurusan*') ? 'bg-white text-[#0084f4] shadow-xs' : 'hover:text-[#0f172a]' }}">
                        Jurusan
                    </a>
                    <a href="{{ route('public.karya.index') }}"
                        class="px-3 py-1.5 rounded-full transition {{ request()->is('karya*') ? 'bg-white text-[#0084f4] shadow-xs' : 'hover:text-[#0f172a]' }}">
                        Karya
                    </a>
                    <a href="{{ route('public.alumni.index') }}"
                        class="px-3 py-1.5 rounded-full transition {{ request()->is('alumni*') ? 'bg-white text-[#0084f4] shadow-xs' : 'hover:text-[#0f172a]' }}">
                        Alumni
                    </a>
                    <a href="{{ route('public.pengumuman.index') }}"
                        class="px-3 py-1.5 rounded-full transition {{ request()->is('pengumuman*') ? 'bg-white text-[#0084f4] shadow-xs' : 'hover:text-[#0f172a]' }}">
                        Pengumuman
                    </a>
                    <a href="{{ route('cek-kelulusan.show') }}"
                        class="px-3 py-1.5 rounded-full transition {{ request()->is('cek-kelulusan*') ? 'bg-white text-[#0084f4] shadow-xs' : 'hover:text-[#0f172a]' }}">
                        Cek Kelulusan
                    </a>
                </nav>

                <div class="hidden lg:flex items-center gap-2 text-xs font-semibold shrink-0">
                    @auth
                        @php $user = auth()->user(); @endphp
                        @if ($user->isAdmin())
                            <x-ui.button :href="route('admin.dashboard')" variant="outline" size="md">
                                <i data-lucide="shield-check" class="h-3.5 w-3.5 text-[#0084f4]"></i>
                                <span>Panel TU</span>
                            </x-ui.button>
                        @elseif ($user->isTeacher())
                            <x-ui.button :href="route('teacher.dashboard')" variant="outline" size="md">
                                <i data-lucide="file-check-2" class="h-3.5 w-3.5 text-[#0084f4]"></i>
                                <span>Panel Guru</span>
                            </x-ui.button>
                        @else
                            <x-ui.button :href="route('portal.dashboard')" variant="outline" size="md">
                                <i data-lucide="graduation-cap" class="h-3.5 w-3.5 text-[#0084f4]"></i>
                                <span>Portal Saya</span>
                            </x-ui.button>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-ui.button type="submit" variant="ghost" size="md">
                                <i data-lucide="log-out" class="h-3.5 w-3.5"></i>
                                <span>Keluar</span>
                            </x-ui.button>
                        </form>
                    @else
                        <x-ui.button :href="route('login')" variant="default" size="md" data-motion-press>
                            <i data-lucide="log-in" class="h-3.5 w-3.5"></i>
                            <span>Masuk Portal</span>
                        </x-ui.button>
                    @endauth
                </div>

                <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="fallback-mobile-menu"
                    aria-label="Toggle menu navigasi"
                    class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200/75 bg-[#f2f6fb] text-[#0f172a] hover:bg-slate-100 transition cursor-pointer">
                    <span x-show="!mobileOpen"><i data-lucide="menu" class="h-4 w-4"></i></span>
                    <span x-show="mobileOpen" x-cloak><i data-lucide="x" class="h-4 w-4"></i></span>
                </button>
            </div>

            <div id="fallback-mobile-menu"
                x-show="mobileOpen"
                x-cloak
                @keydown.escape.window="mobileOpen = false"
                class="lg:hidden border-t border-slate-200/75 bg-white px-4 py-3 space-y-2">
                <nav aria-label="Menu mobile" class="flex flex-col gap-1 text-xs font-semibold">
                    <a href="{{ url('/') }}" class="px-3.5 py-2 rounded-xl transition {{ request()->is('/') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'text-[#64748b] hover:bg-[#f2f6fb] hover:text-[#0f172a]' }}">Beranda</a>
                    <a href="{{ url('/#jurusan') }}" class="px-3.5 py-2 rounded-xl transition {{ request()->is('jurusan*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'text-[#64748b] hover:bg-[#f2f6fb] hover:text-[#0f172a]' }}">Jurusan</a>
                    <a href="{{ route('public.karya.index') }}" class="px-3.5 py-2 rounded-xl transition {{ request()->is('karya*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'text-[#64748b] hover:bg-[#f2f6fb] hover:text-[#0f172a]' }}">Karya</a>
                    <a href="{{ route('public.alumni.index') }}" class="px-3.5 py-2 rounded-xl transition {{ request()->is('alumni*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'text-[#64748b] hover:bg-[#f2f6fb] hover:text-[#0f172a]' }}">Alumni</a>
                    <a href="{{ route('public.pengumuman.index') }}" class="px-3.5 py-2 rounded-xl transition {{ request()->is('pengumuman*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'text-[#64748b] hover:bg-[#f2f6fb] hover:text-[#0f172a]' }}">Pengumuman</a>
                    <a href="{{ route('cek-kelulusan.show') }}" class="px-3.5 py-2 rounded-xl transition {{ request()->is('cek-kelulusan*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'text-[#64748b] hover:bg-[#f2f6fb] hover:text-[#0f172a]' }}">Cek Kelulusan</a>
                </nav>
                <div class="pt-2 border-t border-slate-200/75 flex items-center justify-between gap-2 text-xs font-semibold">
                    @auth
                        @php $user = auth()->user(); @endphp
                        @if ($user->isAdmin())
                            <x-ui.button :href="route('admin.dashboard')" variant="outline" size="sm">Panel TU</x-ui.button>
                        @elseif ($user->isTeacher())
                            <x-ui.button :href="route('teacher.dashboard')" variant="outline" size="sm">Panel Guru</x-ui.button>
                        @else
                            <x-ui.button :href="route('portal.dashboard')" variant="outline" size="sm">Portal Saya</x-ui.button>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-ui.button type="submit" variant="ghost" size="sm">Keluar</x-ui.button>
                        </form>
                    @else
                        <x-ui.button :href="route('login')" variant="default" size="md" class="w-full">
                            Masuk Portal
                        </x-ui.button>
                    @endauth
                </div>
            </div>
        </header>
    @endif

    <main class="flex-1">
        @if (session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <x-ui.alert variant="info" class="flex items-center gap-2.5">
                    <i data-lucide="check" class="h-4 w-4 text-[#0084f4] shrink-0"></i>
                    <span>{{ session('status') }}</span>
                </x-ui.alert>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <x-ui.alert variant="destructive">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-ui.alert>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="relative overflow-hidden bg-white border-t border-slate-200/75 lg:h-screen lg:min-h-[640px] flex flex-col justify-between">
        {{-- Full-footer atmospheric sky layer + ultra-smooth white-to-sky gradient --}}
        <img src="{{ asset('images/hero-sky-clouds.webp') }}" alt="" aria-hidden="true"
            class="absolute inset-x-0 bottom-0 h-[82%] w-full object-cover object-[50%_30%] pointer-events-none select-none">
        <div aria-hidden="true" class="absolute inset-0 pointer-events-none"
            style="background: linear-gradient(180deg, #ffffff 0%, #ffffff 18%, rgba(246, 250, 255, 0.92) 34%, rgba(226, 240, 255, 0.68) 50%, rgba(190, 224, 255, 0.28) 66%, rgba(255, 255, 255, 0) 82%);">
        </div>

        <div class="relative z-20 w-full max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20 pb-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
                {{-- Left Brand & Tagline --}}
                <div class="lg:col-span-4 space-y-4">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-[#0f172a] font-bold text-lg tracking-tight">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#0f172a] text-white text-xs font-bold">
                            S1
                        </span>
                        <span>SMK Nusantara</span>
                    </a>
                    <p class="text-sm text-[#475569] leading-relaxed max-w-xs">
                        Portal resmi kelulusan, logbook karya tervalidasi guru, dan direktori alumni SMK Negeri 1 Nusantara.
                    </p>
                    <p class="text-xs text-[#64748b]">
                        NPSN 20219312 &middot; Akreditasi A &middot; Jl. Pendidikan Raya No. 1, Purwokerto
                    </p>
                    <div class="flex items-center gap-2.5 pt-1 text-[#0f172a]">
                        <a href="mailto:tu@smkn1.sch.id" aria-label="Email Tata Usaha" title="tu@smkn1.sch.id"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#f2f6fb] border border-slate-200/80 hover:border-[#0084f4] hover:text-[#0084f4] transition">
                            <i data-lucide="megaphone" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('public.karya.index') }}" aria-label="Galeri Karya" title="Galeri Karya"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#f2f6fb] border border-slate-200/80 hover:border-[#0084f4] hover:text-[#0084f4] transition">
                            <i data-lucide="book-open" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('public.alumni.index') }}" aria-label="Direktori Alumni" title="Direktori Alumni"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#f2f6fb] border border-slate-200/80 hover:border-[#0084f4] hover:text-[#0084f4] transition">
                            <i data-lucide="users" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('verify.lookup') }}" aria-label="Verifikasi HRD" title="Verifikasi HRD"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#f2f6fb] border border-slate-200/80 hover:border-[#0084f4] hover:text-[#0084f4] transition">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                {{-- Right 4 Compact Link Columns --}}
                <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-4 gap-8 text-sm">
                    <div class="space-y-3.5">
                        <h2 class="text-xs font-bold text-[#0f172a]">Sekolah</h2>
                        <ul class="space-y-2.5 text-sm text-[#475569]">
                            <li><a href="{{ url('/#jurusan') }}" class="hover:text-[#0084f4] transition">Program Keahlian</a></li>
                            <li><a href="{{ route('public.karya.index') }}" class="hover:text-[#0084f4] transition">Galeri Karya</a></li>
                            <li><a href="{{ route('public.alumni.index') }}" class="hover:text-[#0084f4] transition">Direktori Alumni</a></li>
                            <li><a href="{{ route('public.pengumuman.index') }}" class="hover:text-[#0084f4] transition">Pengumuman</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3.5">
                        <h2 class="text-xs font-bold text-[#0f172a]">Layanan</h2>
                        <ul class="space-y-2.5 text-sm text-[#475569]">
                            <li><a href="{{ route('cek-kelulusan.show') }}" class="hover:text-[#0084f4] transition">Cek Kelulusan</a></li>
                            <li><a href="{{ route('verify.lookup') }}" class="hover:text-[#0084f4] transition">Verifikasi HRD</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-[#0084f4] transition">Masuk Portal</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3.5">
                        <h2 class="text-xs font-bold text-[#0f172a]">Kompetensi</h2>
                        <ul class="space-y-2.5 text-sm text-[#475569]">
                            <li><a href="{{ route('public.jurusan.show', 'rekayasa-perangkat-lunak') }}" class="hover:text-[#0084f4] transition">RPL</a></li>
                            <li><a href="{{ route('public.jurusan.show', 'teknik-komputer-dan-jaringan') }}" class="hover:text-[#0084f4] transition">TKJ</a></li>
                            <li><a href="{{ route('public.jurusan.show', 'desain-komunikasi-visual') }}" class="hover:text-[#0084f4] transition">DKV</a></li>
                            <li><a href="{{ route('public.jurusan.show', 'akuntansi-dan-keuangan-lembaga') }}" class="hover:text-[#0084f4] transition">AKL</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3.5">
                        <h2 class="text-xs font-bold text-[#0f172a]">Kepatuhan</h2>
                        <ul class="space-y-2.5 text-sm text-[#475569]">
                            <li><span>Privasi UU PDP</span></li>
                            <li><span>Senin&ndash;Jumat 07.30&ndash;15.30</span></li>
                            <li><a href="mailto:tu@smkn1.sch.id" class="hover:text-[#0084f4] transition">tu@smkn1.sch.id</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Horizon: Giant Wordmark + Higher Rolling Hills --}}
        <div class="relative h-56 sm:h-72 lg:h-[44vh] lg:min-h-[280px] lg:max-h-[400px] w-full overflow-hidden select-none pointer-events-none">
            {{-- Oversized Wordmark cleanly visible against blue sky & tucked behind hills --}}
            <div class="relative z-10 h-full flex items-end justify-center pb-16 sm:pb-24 lg:pb-28">
                <span class="text-[14.5vw] sm:text-[13.5vw] lg:text-[12vw] font-extrabold tracking-[-0.055em] leading-[0.8] text-white drop-shadow-[0_2px_12px_rgba(2,103,193,0.18)] lowercase">
                    nusantara
                </span>
            </div>

            {{-- Higher Rolling Green Hills --}}
            <svg viewBox="0 0 1440 180" preserveAspectRatio="none" aria-hidden="true"
                class="absolute bottom-0 inset-x-0 w-full h-32 sm:h-40 lg:h-48 z-20">
                <defs>
                    <linearGradient id="hill-back" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#48a842" />
                        <stop offset="100%" stop-color="#276e2a" />
                    </linearGradient>
                    <linearGradient id="hill-front" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#60be4c" />
                        <stop offset="100%" stop-color="#1f5d24" />
                    </linearGradient>
                </defs>
                <path d="M0 78 C 250 18, 520 32, 810 86 C 1070 132, 1260 30, 1440 58 L1440 180 L0 180 Z" fill="url(#hill-back)" />
                <path d="M0 112 C 290 146, 560 44, 910 96 C 1160 132, 1315 80, 1440 102 L1440 180 L0 180 Z" fill="url(#hill-front)" />
            </svg>
        </div>
    </footer>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Portal Alumni SMK'))</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn1-purwokerto.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-smkn1-purwokerto.png') }}">
    <meta property="og:image" content="{{ asset('images/logo-smkn1-purwokerto.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @yield('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('jsonld')
</head>
<body class="min-h-screen bg-white text-[#0f172a] antialiased flex flex-col">
    <div id="spa-root" class="flex-1 flex flex-col">
    @hasSection('hero_header')
        @yield('hero_header')
    @else
        <header x-data="{ mobileOpen: false }" class="bg-white border-b border-slate-300 sticky top-0 z-30">
            <div class="max-w-[1360px] mx-auto border-x border-slate-300 px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-bold text-[#0f172a] text-sm sm:text-base tracking-tight shrink-0">
                    <img src="{{ asset('images/logo-smkn1-purwokerto.png') }}" alt="Logo SMK Negeri 1 Purwokerto" class="h-9 w-9 object-contain shrink-0">
                    <span>SMK Negeri 1 Purwokerto</span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 text-xs font-semibold text-[#64748b]">
                    <a href="{{ url('/') }}"
                        class="px-3 py-1.5 transition {{ request()->is('/') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'hover:text-[#0f172a]' }}">
                        Beranda
                    </a>
                    <a href="{{ url('/#jurusan') }}"
                        class="px-3 py-1.5 transition {{ request()->is('jurusan*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'hover:text-[#0f172a]' }}">
                        Jurusan
                    </a>
                    <a href="{{ route('public.karya.index') }}"
                        class="px-3 py-1.5 transition {{ request()->is('karya*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'hover:text-[#0f172a]' }}">
                        Karya
                    </a>
                    <a href="{{ route('public.alumni.index') }}"
                        class="px-3 py-1.5 transition {{ request()->is('alumni*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'hover:text-[#0f172a]' }}">
                        Alumni
                    </a>
                    <a href="{{ route('public.pengumuman.index') }}"
                        class="px-3 py-1.5 transition {{ request()->is('pengumuman*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'hover:text-[#0f172a]' }}">
                        Pengumuman
                    </a>
                    <a href="{{ route('cek-kelulusan.show') }}"
                        class="px-3 py-1.5 transition {{ request()->is('cek-kelulusan*') ? 'bg-[#f2f6fb] text-[#0084f4]' : 'hover:text-[#0f172a]' }}">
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
    </div>

    <footer class="w-full bg-white border-t border-slate-300">
        <div class="max-w-[1360px] mx-auto border-x border-slate-300">
            <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
                {{-- Left Brand & Info Cell --}}
                @php $siteSettings = \App\Models\SchoolSetting::allMap(); @endphp
                <div class="lg:col-span-4 p-8 sm:p-10 bg-[#fafbfc] flex flex-col justify-between gap-6">
                    <div class="space-y-3">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-[#0f172a] font-bold text-base tracking-tight">
                            <img src="{{ asset('images/logo-smkn1-purwokerto.png') }}" alt="Logo {{ $siteSettings['school_name'] }}" class="h-9 w-9 object-contain shrink-0">
                            <span>{{ $siteSettings['school_name'] }}</span>
                        </a>
                        <p class="text-xs sm:text-sm text-[#64748b] leading-relaxed">
                            {{ $siteSettings['hero_description'] }}
                        </p>
                        <p class="text-[11px] text-[#64748b]">
                            NPSN {{ $siteSettings['school_npsn'] }} &middot; {{ $siteSettings['school_address'] }} &middot; {{ $siteSettings['service_hours'] }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 pt-2 text-[#0f172a]">
                        <a href="mailto:{{ $siteSettings['school_email'] }}" aria-label="Email Tata Usaha" title="{{ $siteSettings['school_email'] }}"
                            class="inline-flex h-9 w-9 items-center justify-center bg-white border border-slate-300 hover:border-[#0084f4] hover:text-[#0084f4] transition">
                            <i data-lucide="megaphone" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('public.karya.index') }}" aria-label="Galeri Karya" title="Galeri Karya"
                            class="inline-flex h-9 w-9 items-center justify-center bg-white border border-slate-300 hover:border-[#0084f4] hover:text-[#0084f4] transition">
                            <i data-lucide="book-open" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('public.alumni.index') }}" aria-label="Direktori Alumni" title="Direktori Alumni"
                            class="inline-flex h-9 w-9 items-center justify-center bg-white border border-slate-300 hover:border-[#0084f4] hover:text-[#0084f4] transition">
                            <i data-lucide="users" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('verify.lookup') }}" aria-label="Verifikasi HRD" title="Verifikasi HRD"
                            class="inline-flex h-9 w-9 items-center justify-center bg-white border border-slate-300 hover:border-[#0084f4] hover:text-[#0084f4] transition">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                {{-- Right 4 Kotak Link Columns --}}
                <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 divide-x divide-slate-300 text-sm">
                    <div class="p-6 xl:p-7 space-y-3">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#0f172a]">Sekolah</h2>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-[#475569]">
                            <li><a href="{{ url('/#jurusan') }}" class="hover:text-[#0084f4] transition">Jurusan</a></li>
                            <li><a href="{{ route('public.karya.index') }}" class="hover:text-[#0084f4] transition">Karya</a></li>
                            <li><a href="{{ route('public.alumni.index') }}" class="hover:text-[#0084f4] transition">Alumni</a></li>
                            <li><a href="{{ route('public.pengumuman.index') }}" class="hover:text-[#0084f4] transition">Pengumuman</a></li>
                        </ul>
                    </div>

                    <div class="p-6 xl:p-7 space-y-3">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#0f172a]">Layanan</h2>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-[#475569]">
                            <li><a href="{{ route('cek-kelulusan.show') }}" class="hover:text-[#0084f4] transition">Cek Kelulusan</a></li>
                            <li><a href="{{ route('verify.lookup') }}" class="hover:text-[#0084f4] transition">Verifikasi HRD</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-[#0084f4] transition">Masuk Portal</a></li>
                            <li><a href="{{ route('password.request') }}" class="hover:text-[#0084f4] transition">Lupa Sandi</a></li>
                        </ul>
                    </div>

                    <div class="p-6 xl:p-7 space-y-3">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#0f172a]">Kompetensi</h2>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-[#475569]">
                            <li><a href="{{ route('public.jurusan.show', 'rekayasa-perangkat-lunak') }}" class="hover:text-[#0084f4] transition">RPL</a></li>
                            <li><a href="{{ route('public.jurusan.show', 'teknik-komputer-dan-jaringan') }}" class="hover:text-[#0084f4] transition">TKJ</a></li>
                            <li><a href="{{ route('public.jurusan.show', 'desain-komunikasi-visual') }}" class="hover:text-[#0084f4] transition">DKV</a></li>
                            <li><a href="{{ route('public.jurusan.show', 'akuntansi-dan-keuangan-lembaga') }}" class="hover:text-[#0084f4] transition">AKL</a></li>
                        </ul>
                    </div>

                    <div class="p-6 xl:p-7 space-y-3 min-w-0">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#0f172a]">Kepatuhan</h2>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-[#475569]">
                            <li><a href="{{ route('public.tos', ['tab' => 'privacy']) }}" class="hover:text-[#0084f4] transition">Privasi</a></li>
                            <li><a href="{{ route('public.tos', ['tab' => 'terms']) }}" class="hover:text-[#0084f4] transition">Ketentuan</a></li>
                            <li class="text-xs">{{ str_replace(['Senin–Jumat', 'Senin-Jumat', ' WIB'], ['Sen–Jum', 'Sen–Jum', ''], $siteSettings['service_hours']) }}</li>
                            <li><a href="mailto:{{ $siteSettings['school_email'] }}" title="{{ $siteSettings['school_email'] }}" class="text-xs hover:text-[#0084f4] transition">Email TU</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Bottom Copyright & Compliance Bar --}}
            <div class="border-t border-slate-300 px-8 py-5 bg-[#fafbfc] flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-[#64748b]">
                <p>&copy; {{ date('Y') }} {{ $siteSettings['school_name'] }}. Seluruh hak dilindungi.</p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('public.tos', ['tab' => 'privacy']) }}" class="hover:text-[#0084f4] transition">Privasi UU PDP</a>
                    <span>&middot;</span>
                    <a href="{{ route('public.tos', ['tab' => 'terms']) }}" class="hover:text-[#0084f4] transition">Ketentuan Layanan</a>
                    <span>&middot;</span>
                    <a href="{{ route('public.tos', ['tab' => 'faq']) }}" class="hover:text-[#0084f4] transition">FAQ</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

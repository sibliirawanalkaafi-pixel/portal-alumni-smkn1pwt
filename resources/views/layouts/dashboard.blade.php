<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard — SMK Negeri 1 Purwokerto')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn1-purwokerto.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-smkn1-purwokerto.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @yield('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $authUser = auth()->user();
    $initials = strtoupper(substr((string) ($authUser?->name ?? 'S1'), 0, 2));
    $searchAction = match (true) {
        $authUser?->isAdmin() => route('admin.users.index'),
        $authUser?->isTeacher() => route('teacher.dashboard'),
        default => route('public.alumni.index'),
    };
    $searchPlaceholder = match (true) {
        $authUser?->isAdmin() => 'Cari siswa, guru, atau NISN...',
        $authUser?->isTeacher() => 'Cari karya atau nama siswa...',
        default => 'Cari alumni atau keahlian...',
    };
@endphp
<body class="min-h-screen bg-[#fafbfc] text-[#0f172a] antialiased" x-data="{ railOpen: false }">
    <div class="max-w-[1440px] mx-auto bg-white border-x border-slate-300 flex flex-col lg:flex-row min-h-screen">
        {{-- Left Vertical Icon Rail (Desktop >= 1024px) --}}
        <aside aria-label="Navigasi samping" class="w-16 shrink-0 hidden lg:flex flex-col items-center py-4 gap-5 border-r border-slate-300 bg-[#fafbfc]">
            <a href="{{ url('/') }}" title="Beranda SMK Negeri 1 Purwokerto" aria-label="Beranda SMK Negeri 1 Purwokerto"
                class="h-10 w-10 flex items-center justify-center">
                <img src="{{ asset('images/logo-smkn1-purwokerto.png') }}" alt="Logo SMK Negeri 1 Purwokerto" class="h-10 w-10 object-contain shrink-0">
            </a>

            <div class="flex flex-col items-center gap-4 w-full px-2">
                {{-- Primary Role Navigation --}}
                <nav aria-label="Menu peran utama" class="flex flex-col items-center gap-1 w-full">
                    @if ($authUser?->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" title="Ringkasan TU" aria-label="Ringkasan TU"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="home" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('admin.graduations.index') }}" title="Kelulusan & SKL" aria-label="Kelulusan & SKL"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('admin.graduations.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="graduation-cap" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('admin.announcements.index') }}" title="Pengumuman" aria-label="Pengumuman"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="megaphone" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('admin.majors.index') }}" title="Master Jurusan" aria-label="Master Jurusan"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('admin.majors.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="building-2" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('admin.users.index') }}" title="Kelola Pengguna" aria-label="Kelola Pengguna"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('admin.users.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="users" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('admin.portfolios.index') }}" title="Kelola Karya & Take Down" aria-label="Kelola Karya & Take Down"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('admin.portfolios.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="book-open" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('admin.password-resets.index') }}" title="Reset Sandi TU" aria-label="Reset Sandi TU"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('admin.password-resets.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('admin.reports.index') }}" title="Laporan & Ekspor" aria-label="Laporan & Ekspor"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('admin.reports.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="file-check-2" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('admin.settings.edit') }}" title="Pengaturan Website" aria-label="Pengaturan Website"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="settings" class="h-4 w-4"></i>
                        </a>
                    @elseif ($authUser?->isTeacher())
                        <a href="{{ route('teacher.dashboard') }}" title="Antrean Review" aria-label="Antrean Review"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('teacher.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="file-check-2" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('public.karya.index') }}" title="Galeri Karya Publik" aria-label="Galeri Karya Publik"
                            class="h-10 w-full flex items-center justify-center border border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a] transition">
                            <i data-lucide="book-open" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('public.alumni.index') }}" title="Direktori Alumni" aria-label="Direktori Alumni"
                            class="h-10 w-full flex items-center justify-center border border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a] transition">
                            <i data-lucide="users" class="h-4 w-4"></i>
                        </a>
                    @else
                        <a href="{{ route('portal.dashboard') }}" title="Ringkasan Portal" aria-label="Ringkasan Portal"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('portal.dashboard') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="home" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('portal.profile.edit') }}" title="Profil & Privasi" aria-label="Profil & Privasi"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('portal.profile.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="settings" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('portal.portfolios.index') }}" title="Logbook Karya" aria-label="Logbook Karya"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('portal.portfolios.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="book-open" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('portal.certificates.index') }}" title="Brankas Sertifikat" aria-label="Brankas Sertifikat"
                            class="h-10 w-full flex items-center justify-center border transition {{ request()->routeIs('portal.certificates.*') ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a]' }}">
                            <i data-lucide="award" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('cek-kelulusan.show') }}" title="Cek Kelulusan" aria-label="Cek Kelulusan"
                            class="h-10 w-full flex items-center justify-center border border-transparent text-[#64748b] hover:bg-white hover:border-slate-300 hover:text-[#0f172a] transition">
                            <i data-lucide="file-check-2" class="h-4 w-4"></i>
                        </a>
                    @endif
                </nav>

                {{-- Secondary Links --}}
                <div class="pt-3 border-t border-slate-300 w-full flex flex-col items-center gap-1">
                    <a href="{{ url('/') }}" title="Beranda Publik" aria-label="Beranda Publik"
                        class="h-8 w-full flex items-center justify-center text-[#64748b] hover:bg-white hover:text-[#0f172a] transition">
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                    </a>
                    <a href="{{ route('public.pengumuman.index') }}" title="Pengumuman Sekolah" aria-label="Pengumuman Sekolah"
                        class="h-8 w-full flex items-center justify-center text-[#64748b] hover:bg-white hover:text-[#0f172a] transition">
                        <i data-lucide="megaphone" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>

            <div class="mt-auto flex flex-col items-center gap-2 w-full px-2 pt-3 border-t border-slate-300">
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar"
                        class="h-9 w-full flex items-center justify-center text-[#64748b] hover:bg-white hover:text-[#0f172a] transition cursor-pointer">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                    </button>
                </form>
                <span title="{{ $authUser?->name }}" class="bg-[#0084f4] text-white font-bold h-9 w-9 flex items-center justify-center text-xs">
                    {{ $initials }}
                </span>
            </div>
        </aside>

        {{-- Right Main Workspace --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top Bar --}}
            <header class="px-5 sm:px-7 py-3.5 border-b border-slate-300 bg-white flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 flex-1 min-w-[200px] max-w-md">
                    <button type="button"
                        @click="railOpen = !railOpen"
                        :aria-expanded="railOpen.toString()"
                        aria-controls="quest-mobile-drawer"
                        aria-label="Toggle navigasi dashboard"
                        class="lg:hidden inline-flex h-9 w-9 items-center justify-center bg-white border border-slate-300 text-[#0f172a] shrink-0 cursor-pointer">
                        <span x-show="!railOpen"><i data-lucide="menu" class="h-4 w-4"></i></span>
                        <span x-show="railOpen" x-cloak><i data-lucide="x" class="h-4 w-4"></i></span>
                    </button>

                    <form method="GET" action="{{ $searchAction }}" class="flex-1 relative">
                        <i data-lucide="search" class="h-3.5 w-3.5 text-[#64748b] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ $searchPlaceholder }}"
                            aria-label="Pencarian cepat"
                            class="w-full bg-[#fafbfc] border border-slate-300 pl-9 pr-3.5 py-2 text-xs text-[#0f172a] placeholder:text-[#64748b] focus:bg-white focus:border-[#0084f4] focus:outline-none">
                    </form>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @yield('dashboard_tabs')
                </div>

                <div class="flex items-center gap-2">
                    @yield('dashboard_cta')
                </div>
            </header>

            {{-- Mobile Rail Drawer (<1024px) --}}
            <div id="quest-mobile-drawer"
                x-show="railOpen"
                x-cloak
                @keydown.escape.window="railOpen = false"
                class="lg:hidden border-b border-[#e7e2d8] bg-white px-5 py-4 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="bg-[#f5c438] text-[#1c1b18] font-bold h-8 w-8 rounded-full flex items-center justify-center text-xs">{{ $initials }}</span>
                        <span class="text-xs font-bold text-[#1c1b18]">{{ $authUser?->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#78716c] hover:text-[#1c1b18] cursor-pointer">
                            <i data-lucide="log-out" class="h-3.5 w-3.5"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
                <nav aria-label="Menu mobile dashboard" class="flex flex-wrap gap-1.5 text-xs font-semibold">
                    @if ($authUser?->isAdmin())
                        @include('admin.partials.nav')
                    @elseif ($authUser?->isTeacher())
                        @include('teacher.partials.nav')
                    @else
                        @include('portal.partials.nav')
                    @endif
                </nav>
            </div>

            {{-- Main Body --}}
            <main class="flex-1 p-5 sm:p-7 space-y-6">
                @if (session('status'))
                    <x-ui.alert variant="info" class="flex items-center gap-2.5 bg-white">
                        <i data-lucide="check" class="h-4 w-4 text-[#1c1b18] shrink-0"></i>
                        <span>{{ session('status') }}</span>
                    </x-ui.alert>
                @endif

                @if ($errors->any())
                    <x-ui.alert variant="destructive">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-ui.alert>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

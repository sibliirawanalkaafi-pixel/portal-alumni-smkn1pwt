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
<body class="min-h-screen bg-white text-slate-900 antialiased flex flex-col">
    @hasSection('hero_header')
        @yield('hero_header')
    @else
        <div class="h-1 w-full tri-accent-bar"></div>
        <header class="bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-bold text-slate-900 text-base tracking-tight">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-blue-600 text-white text-xs font-extrabold shadow-sm relative overflow-hidden">
                        <span class="absolute top-0 left-0 right-0 h-1 tri-accent-bar"></span>
                        SMK
                    </span>
                    <span>Portal Alumni</span>
                </a>

                <nav class="hidden md:flex items-center gap-1 rounded-full bg-slate-100/90 border border-slate-200/80 p-1 text-xs font-semibold text-slate-600">
                    <a href="{{ url('/') }}" class="px-3.5 py-1.5 rounded-full hover:bg-white hover:text-blue-600 transition {{ request()->is('/') ? 'bg-white text-blue-600 shadow-xs' : '' }}">Beranda</a>
                    <a href="{{ route('public.alumni.index') }}" class="px-3.5 py-1.5 rounded-full hover:bg-white hover:text-blue-600 transition {{ request()->is('alumni*') ? 'bg-white text-blue-600 shadow-xs' : '' }}">Direktori</a>
                    <a href="{{ route('cek-kelulusan.show') }}" class="px-3.5 py-1.5 rounded-full hover:bg-white hover:text-red-600 transition {{ request()->is('cek-kelulusan*') ? 'bg-white text-red-600 shadow-xs' : '' }}">Cek Kelulusan</a>
                </nav>

                <div class="flex items-center gap-2.5 text-xs font-semibold">
                    @auth
                        @php $user = auth()->user(); @endphp
                        @if ($user->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-full bg-blue-50 text-blue-700 hover:bg-blue-100 transition">Panel TU</a>
                        @elseif ($user->isTeacher())
                            <a href="{{ route('teacher.dashboard') }}" class="px-4 py-2 rounded-full bg-amber-50 text-amber-800 hover:bg-amber-100 transition">Panel Guru</a>
                        @else
                            <a href="{{ route('portal.dashboard') }}" class="px-4 py-2 rounded-full bg-blue-50 text-blue-700 hover:bg-blue-100 transition">Portal Saya</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 rounded-full text-red-600 hover:bg-red-50 transition cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900 hover:bg-blue-600 text-white transition shadow-xs">
                            <span>Masuk Portal</span>
                            <span class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-amber-400 text-slate-950 text-[10px] font-bold">+</span>
                        </a>
                    @endauth
                </div>
            </div>
        </header>
    @endif

    <main class="flex-1">
        @if (session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                    <span>{{ session('status') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200/80 bg-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex h-2.5 w-8 rounded-full tri-accent-bar"></span>
                <p class="font-medium text-slate-700">&copy; {{ date('Y') }} SMK Negeri 1 Nusantara &mdash; Portal Kelulusan &amp; Alumni.</p>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ route('public.alumni.index') }}" class="hover:text-blue-600">Direktori</a>
                <a href="{{ route('cek-kelulusan.show') }}" class="hover:text-red-600">Cek Kelulusan</a>
                <span>Privasi dilindungi UU PDP</span>
            </div>
        </div>
    </footer>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('code') — @yield('title') | SMK Negeri 1 Purwokerto</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn1-purwokerto.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-smkn1-purwokerto.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#fafbfc] text-[#0f172a] antialiased flex flex-col justify-between">
    <header class="w-full bg-white border-b border-slate-300">
        <div class="max-w-[1360px] mx-auto border-x border-slate-300 px-6 sm:px-10 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 font-bold text-sm sm:text-base text-[#0f172a]">
                <img src="{{ asset('images/logo-smkn1-purwokerto.png') }}" alt="Logo SMK Negeri 1 Purwokerto" class="h-8 w-8 object-contain shrink-0">
                <span>SMK Negeri 1 Purwokerto</span>
            </a>
            <div class="flex items-center gap-3 text-xs font-semibold">
                <a href="{{ url('/') }}" class="text-[#64748b] hover:text-[#0084f4] transition">Beranda</a>
                <a href="{{ url('/cek-kelulusan') }}" class="text-[#64748b] hover:text-[#0084f4] transition">Cek Kelulusan</a>
                <a href="{{ url('/login') }}" class="bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2 transition">Masuk Portal</a>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full bg-white border-b border-slate-300 flex">
        <div class="max-w-[1360px] w-full mx-auto border-x border-slate-300 flex flex-col">
            <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full">
                <span class="bg-slate-300"></span>
                <span class="bg-[#0084f4]"></span>
                <span class="bg-pink-400"></span>
                <span class="bg-violet-400"></span>
                <span class="bg-[#16a34a]"></span>
                <span class="bg-amber-400"></span>
            </div>

            <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
                <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 flex flex-col justify-center space-y-6">
                    <div class="space-y-2">
                        <span class="inline-block px-2.5 py-1 border border-slate-300 bg-[#fafbfc] text-xs font-bold uppercase tracking-wider text-[#0084f4]">
                            HTTP @yield('code')
                        </span>
                        <h1 class="text-3xl sm:text-5xl font-bold text-[#0f172a] tracking-tight leading-tight">
                            @yield('title')
                        </h1>
                    </div>

                    <p class="text-sm sm:text-base text-[#475569] leading-relaxed max-w-xl text-justify">
                        @yield('message')
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="{{ url('/') }}"
                            class="bg-[#0f172a] hover:bg-[#0084f4] text-white px-5 py-3 text-xs sm:text-sm font-semibold transition">
                            Kembali ke Beranda
                        </a>
                        @yield('extra_action')
                        <button type="button" onclick="history.back()"
                            class="border border-slate-300 bg-white hover:bg-[#f2f6fb] text-[#0f172a] px-5 py-3 text-xs sm:text-sm font-semibold transition cursor-pointer">
                            Halaman Sebelumnya
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5 p-8 sm:p-12 bg-[#fafbfc] flex flex-col items-center justify-center gap-6">
                    @yield('illustration')
                    <div class="w-full max-w-xs border border-slate-300 bg-white divide-y divide-slate-200 text-xs">
                        <div class="px-4 py-2.5 flex items-center justify-between">
                            <span class="text-[#64748b]">Kode Status</span>
                            <strong class="text-[#0f172a]">@yield('code')</strong>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between">
                            <span class="text-[#64748b]">Portal</span>
                            <strong class="text-[#0f172a]">SMK Negeri 1 Purwokerto</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="w-full bg-[#fafbfc]">
        <div class="max-w-[1360px] mx-auto border-x border-slate-300 px-6 sm:px-10 py-4 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#64748b]">
            <span>&copy; {{ date('Y') }} SMK Negeri 1 Purwokerto</span>
            <a href="{{ url('/privasi-ketentuan') }}" class="hover:text-[#0084f4] transition">Privasi UU PDP &amp; Ketentuan Layanan</a>
        </div>
    </footer>
</body>
</html>

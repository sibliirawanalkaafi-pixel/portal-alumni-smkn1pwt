@extends('layouts.app')

@section('title', 'Masuk Portal — SMK Negeri 1 Purwokerto')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300">
        <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full">
            <span class="bg-slate-300"></span>
            <span class="bg-[#0084f4]"></span>
            <span class="bg-pink-400"></span>
            <span class="bg-violet-400"></span>
            <span class="bg-[#16a34a]"></span>
            <span class="bg-amber-400"></span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
            {{-- Left Column: Illustration & Role Guide --}}
            <div data-motion-reveal class="lg:col-span-7 bg-[#fafbfc] flex flex-col justify-between">
                <div class="p-8 sm:p-12 space-y-6">
                    <div class="space-y-2">
                        <x-ui.badge variant="default">SMK Negeri 1 Purwokerto</x-ui.badge>
                        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0f172a]">
                            Satu Gerbang untuk Siswa, Alumni, Guru &amp; Tata Usaha
                        </h2>
                        <p class="text-sm text-[#64748b] leading-relaxed max-w-xl">
                            Kelola logbook karya, validasi portofolio jurusan, perbarui tracer study, dan terbitkan SKL digital ber-QR resmi dalam satu ekosistem terpadu.
                        </p>
                    </div>

                    <div class="border border-slate-300 bg-white overflow-hidden relative h-56 sm:h-72">
                        <img src="{{ asset('images/smk-lab-activity.webp') }}" alt="Aktivitas belajar dan praktik siswa SMK Negeri 1 Purwokerto"
                            class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a]/85 via-[#0f172a]/25 to-transparent"></div>
                        <div class="absolute bottom-0 inset-x-0 p-5 sm:p-6 text-white flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-sky-300">NPSN 20219312 &middot; Akreditasi A</p>
                                <p class="text-base sm:text-lg font-bold mt-0.5">Portal Akademik &amp; Portofolio Alumni</p>
                            </div>
                            <span class="px-2.5 py-1 border border-white/30 bg-white/10 text-[11px] font-semibold">
                                Kepatuhan UU PDP
                            </span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-300 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-300 bg-white text-xs">
                    <div class="p-5 space-y-1">
                        <p class="font-bold text-[#0084f4]">01 / Siswa &amp; Alumni</p>
                        <p class="text-[#64748b]">Masuk dengan NISN 10 digit atau email pribadi terverifikasi.</p>
                    </div>
                    <div class="p-5 space-y-1">
                        <p class="font-bold text-[#16a34a]">02 / Guru Produktif</p>
                        <p class="text-[#64748b]">Review karya siswa dan validasi sertifikat sesuai jurusan.</p>
                    </div>
                    <div class="p-5 space-y-1">
                        <p class="font-bold text-[#0f172a]">03 / Admin TU</p>
                        <p class="text-[#64748b]">Kelola kelulusan, nomor SKL, pengumuman, dan akun.</p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Login Form --}}
            <div data-motion-reveal class="lg:col-span-5 p-8 sm:p-12 lg:p-14 bg-white flex flex-col justify-center space-y-6">
                <div class="space-y-2 pb-5 border-b border-slate-200">
                    <x-ui.badge variant="default">
                        <i data-lucide="log-in" class="h-3 w-3"></i>
                        <span>Akses Portal</span>
                    </x-ui.badge>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a]">Masuk Portal</h1>
                    <p class="text-xs sm:text-sm text-[#64748b]">
                        Gunakan <strong>NISN (10 digit)</strong> untuk siswa atau <strong>Email</strong> untuk alumni, guru, dan admin TU.
                    </p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf

                    <div class="space-y-1.5">
                        <x-ui.label for="identifier">NISN atau Email</x-ui.label>
                        <x-ui.input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required autofocus
                            placeholder="Contoh: 0081234561 atau email@domain.com" />
                        @error('identifier')
                            <p class="text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <x-ui.label for="password">Kata Sandi</x-ui.label>
                        <x-ui.input id="password" name="password" type="password" placeholder="Masukkan kata sandi" required />
                        @error('password')
                            <p class="text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <label class="inline-flex items-center gap-2 text-[#64748b] cursor-pointer">
                            <input type="checkbox" name="remember" value="1" class="rounded-none border-slate-300 text-[#0084f4]">
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="font-semibold text-[#0084f4] hover:underline">
                            Lupa kata sandi? Minta ke TU
                        </a>
                    </div>

                    <x-ui.button type="submit" variant="default" size="lg" class="w-full py-3.5" data-motion-press>
                        <i data-lucide="log-in" class="h-4 w-4"></i>
                        <span>Masuk Sekarang</span>
                    </x-ui.button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

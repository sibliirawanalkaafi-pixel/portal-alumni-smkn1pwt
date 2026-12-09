@props([
    'active' => '',
    'title' => '',
    'subtitle' => '',
])

<div class="bg-white border-b border-slate-300">
    <section class="max-w-[1360px] mx-auto border-x border-slate-300 bg-white" x-data="{ mobileNav: false }">
        {{-- Top Kotak Navbar --}}
        <header class="border-b border-slate-300 px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 text-[#0f172a] font-bold tracking-tight text-sm sm:text-base shrink-0">
                <img src="{{ asset('images/logo-smkn1-purwokerto.png') }}" alt="Logo SMK Negeri 1 Purwokerto" class="h-9 w-9 object-contain shrink-0">
                <span>SMK Negeri 1 Purwokerto</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 text-xs font-semibold text-[#64748b]">
                <a href="{{ url('/') }}" class="px-3 py-1.5 transition {{ $active === 'home' ? 'text-[#0084f4] bg-[#f2f6fb]' : 'hover:text-[#0f172a]' }}">Beranda</a>
                <a href="{{ url('/#jurusan') }}" class="px-3 py-1.5 transition {{ $active === 'jurusan' ? 'text-[#0084f4] bg-[#f2f6fb]' : 'hover:text-[#0f172a]' }}">Jurusan</a>
                <a href="{{ route('public.karya.index') }}" class="px-3 py-1.5 transition {{ $active === 'karya' ? 'text-[#0084f4] bg-[#f2f6fb]' : 'hover:text-[#0f172a]' }}">Karya</a>
                <a href="{{ route('public.alumni.index') }}" class="px-3 py-1.5 transition {{ $active === 'alumni' ? 'text-[#0084f4] bg-[#f2f6fb]' : 'hover:text-[#0f172a]' }}">Alumni</a>
                <a href="{{ route('public.pengumuman.index') }}" class="px-3 py-1.5 transition {{ $active === 'pengumuman' ? 'text-[#0084f4] bg-[#f2f6fb]' : 'hover:text-[#0f172a]' }}">Pengumuman</a>
                <a href="{{ route('cek-kelulusan.show') }}" class="px-3 py-1.5 transition {{ $active === 'cek-kelulusan' ? 'text-[#0084f4] bg-[#f2f6fb]' : 'hover:text-[#0f172a]' }}">Cek Kelulusan</a>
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
                    aria-controls="page-hero-mobile-nav"
                    aria-label="Toggle menu navigasi"
                    class="lg:hidden inline-flex h-9 w-9 items-center justify-center border border-slate-300 text-[#0f172a] hover:bg-slate-50 transition cursor-pointer">
                    <span x-show="!mobileNav"><i data-lucide="menu" class="h-4 w-4"></i></span>
                    <span x-show="mobileNav" x-cloak><i data-lucide="x" class="h-4 w-4"></i></span>
                </button>
            </div>
        </header>

        {{-- Mobile Drawer --}}
        <div id="page-hero-mobile-nav"
            x-show="mobileNav"
            x-cloak
            @keydown.escape.window="mobileNav = false"
            class="lg:hidden border-b border-slate-300 bg-[#fafbfc] p-3">
            <nav aria-label="Menu mobile" class="flex flex-col gap-1 text-xs font-semibold text-[#0f172a]">
                <a href="{{ url('/') }}" @click="mobileNav = false" class="px-3 py-2 hover:bg-white">Beranda</a>
                <a href="{{ url('/#jurusan') }}" @click="mobileNav = false" class="px-3 py-2 hover:bg-white">Jurusan</a>
                <a href="{{ route('public.karya.index') }}" @click="mobileNav = false" class="px-3 py-2 {{ $active === 'karya' ? 'bg-white text-[#0084f4]' : 'hover:bg-white' }}">Karya</a>
                <a href="{{ route('public.alumni.index') }}" @click="mobileNav = false" class="px-3 py-2 {{ $active === 'alumni' ? 'bg-white text-[#0084f4]' : 'hover:bg-white' }}">Alumni</a>
                <a href="{{ route('public.pengumuman.index') }}" @click="mobileNav = false" class="px-3 py-2 {{ $active === 'pengumuman' ? 'bg-white text-[#0084f4]' : 'hover:bg-white' }}">Pengumuman</a>
                <a href="{{ route('cek-kelulusan.show') }}" @click="mobileNav = false" class="px-3 py-2 {{ $active === 'cek-kelulusan' ? 'bg-white text-[#0084f4]' : 'hover:bg-white' }}">Cek Kelulusan</a>
            </nav>
        </div>

        {{-- Hero Kotak Headline --}}
        <div class="px-6 sm:px-10 py-10 sm:py-12 bg-[#fafbfc]">
            <div class="max-w-3xl space-y-2.5">
                <p class="text-[11px] uppercase tracking-wider text-[#0084f4] font-semibold">
                    SMK Negeri 1 Purwokerto &middot; NPSN 20219312
                </p>
                <h1 data-motion-hero class="text-3xl sm:text-4xl lg:text-[2.75rem] font-bold tracking-[-0.03em] leading-[1.1] text-[#0f172a]">
                    {{ $title }}
                </h1>
                @if ($subtitle)
                    <p data-motion-hero class="text-sm sm:text-base text-[#64748b] leading-relaxed">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Optional Filter Bar Cell --}}
        @if ($slot->isNotEmpty())
            <div data-motion-hero class="border-t border-slate-300 px-6 sm:px-10 py-5 bg-white">
                {{ $slot }}
            </div>
        @endif

        {{-- GitHub Multi-Color Segmented Bar --}}
        <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full">
            <span class="bg-slate-300"></span>
            <span class="bg-[#0084f4]"></span>
            <span class="bg-pink-400"></span>
            <span class="bg-violet-400"></span>
            <span class="bg-[#16a34a]"></span>
            <span class="bg-amber-400"></span>
        </div>
    </section>
</div>

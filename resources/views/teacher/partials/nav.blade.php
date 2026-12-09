<nav aria-label="Menu Panel Guru" class="flex flex-wrap items-center gap-1 rounded-full bg-[#f4f1ea] border border-[#e7e2d8] p-1 text-xs font-semibold">
    <a href="{{ route('teacher.dashboard') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('teacher.*') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Antrean Review
    </a>
    <a href="{{ route('public.karya.index') }}"
        class="px-3.5 py-1.5 rounded-full transition text-[#78716c] hover:text-[#1c1b18]">
        Galeri Karya Publik
    </a>
    <a href="{{ route('public.alumni.index') }}"
        class="px-3.5 py-1.5 rounded-full transition text-[#78716c] hover:text-[#1c1b18]">
        Direktori Alumni
    </a>
</nav>

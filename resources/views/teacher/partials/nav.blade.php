<nav aria-label="Menu Panel Guru" class="flex flex-wrap items-center border border-slate-300 divide-x divide-slate-300 bg-white text-xs font-semibold">
    <a href="{{ route('teacher.dashboard') }}"
        class="px-3.5 py-2 transition {{ request()->routeIs('teacher.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Antrean Review
    </a>
    <a href="{{ route('public.karya.index') }}"
        class="px-3.5 py-2 transition text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]">
        Galeri Karya Publik
    </a>
    <a href="{{ route('public.alumni.index') }}"
        class="px-3.5 py-2 transition text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]">
        Direktori Alumni
    </a>
</nav>

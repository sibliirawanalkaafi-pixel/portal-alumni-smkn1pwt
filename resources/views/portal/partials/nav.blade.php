<nav aria-label="Menu Portal Siswa" class="flex flex-wrap items-center border border-slate-300 divide-x divide-slate-300 bg-white text-xs font-semibold">
    <a href="{{ route('portal.dashboard') }}"
        class="px-3.5 py-2 transition {{ request()->routeIs('portal.dashboard') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Ringkasan
    </a>
    <a href="{{ route('portal.profile.edit') }}"
        class="px-3.5 py-2 transition {{ request()->routeIs('portal.profile.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Profil &amp; Privasi
    </a>
    <a href="{{ route('portal.portfolios.index') }}"
        class="px-3.5 py-2 transition {{ request()->routeIs('portal.portfolios.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Logbook Karya
    </a>
    <a href="{{ route('portal.certificates.index') }}"
        class="px-3.5 py-2 transition {{ request()->routeIs('portal.certificates.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Brankas Sertifikat
    </a>
    <a href="{{ route('cek-kelulusan.show') }}"
        class="px-3.5 py-2 transition text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]">
        Cek Kelulusan
    </a>
</nav>

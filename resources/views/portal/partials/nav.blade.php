<nav aria-label="Menu Portal Siswa" class="flex flex-wrap items-center gap-1 rounded-full bg-[#f4f1ea] border border-[#e7e2d8] p-1 text-xs font-semibold">
    <a href="{{ route('portal.dashboard') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('portal.dashboard') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Ringkasan
    </a>
    <a href="{{ route('portal.profile.edit') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('portal.profile.*') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Profil &amp; Privasi
    </a>
    <a href="{{ route('portal.portfolios.index') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('portal.portfolios.*') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Logbook Karya
    </a>
    <a href="{{ route('portal.certificates.index') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('portal.certificates.*') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Brankas Sertifikat
    </a>
    <a href="{{ route('cek-kelulusan.show') }}"
        class="px-3.5 py-1.5 rounded-full transition text-[#78716c] hover:text-[#1c1b18]">
        Cek Kelulusan
    </a>
</nav>

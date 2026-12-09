<nav aria-label="Menu Panel TU" class="flex flex-wrap items-center border border-slate-300 divide-x divide-slate-300 bg-white text-xs font-semibold">
    <a href="{{ route('admin.dashboard') }}"
        class="px-3 py-2 transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Ringkasan TU
    </a>
    <a href="{{ route('admin.graduations.index') }}"
        class="px-3 py-2 transition {{ request()->routeIs('admin.graduations.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Kelulusan &amp; SKL
    </a>
    <a href="{{ route('admin.portfolios.index') }}"
        class="px-3 py-2 transition {{ request()->routeIs('admin.portfolios.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Kelola Karya
    </a>
    <a href="{{ route('admin.announcements.index') }}"
        class="px-3 py-2 transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Pengumuman
    </a>
    <a href="{{ route('admin.majors.index') }}"
        class="px-3 py-2 transition {{ request()->routeIs('admin.majors.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Jurusan
    </a>
    <a href="{{ route('admin.users.index') }}"
        class="px-3 py-2 transition {{ request()->routeIs('admin.users.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Pengguna
    </a>
    <a href="{{ route('admin.password-resets.index') }}"
        class="px-3 py-2 transition {{ request()->routeIs('admin.password-resets.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Reset Sandi
    </a>
    <a href="{{ route('admin.reports.index') }}"
        class="px-3 py-2 transition {{ request()->routeIs('admin.reports.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Laporan
    </a>
    <a href="{{ route('admin.settings.edit') }}"
        class="px-3 py-2 transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#0f172a] text-white' : 'text-[#64748b] hover:bg-[#fafbfc] hover:text-[#0f172a]' }}">
        Pengaturan Web
    </a>
</nav>

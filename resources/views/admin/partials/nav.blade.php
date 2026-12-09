<nav aria-label="Menu Panel TU" class="flex flex-wrap items-center gap-1 rounded-full bg-[#f4f1ea] border border-[#e7e2d8] p-1 text-xs font-semibold">
    <a href="{{ route('admin.dashboard') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Ringkasan TU
    </a>
    <a href="{{ route('admin.graduations.index') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('admin.graduations.*') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Kelulusan &amp; SKL
    </a>
    <a href="{{ route('admin.announcements.index') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Pengumuman
    </a>
    <a href="{{ route('admin.majors.index') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('admin.majors.*') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Jurusan
    </a>
    <a href="{{ route('admin.users.index') }}"
        class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('admin.users.*') ? 'bg-[#1c1b18] text-white' : 'text-[#78716c] hover:text-[#1c1b18]' }}">
        Pengguna
    </a>
</nav>

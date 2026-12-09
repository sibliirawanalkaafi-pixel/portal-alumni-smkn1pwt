@extends('layouts.dashboard')

@section('title', 'Kelola Pengguna — Admin TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <x-ui.badge variant="accent">Manajemen Akun &amp; RBAC</x-ui.badge>
        <h1 class="text-2xl font-bold text-foreground mt-1.5">Kelola Akun Siswa, Alumni &amp; Guru</h1>
    </div>

    {{-- Form Tambah Akun Siswa / Guru --}}
    <x-ui.card x-data="{ tab: '{{ old('role', 'student') }}' }" variant="default" padding="md" class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-4">
            <h2 class="text-base font-bold text-foreground">Buat Akun Baru</h2>
            <div class="inline-flex rounded-full bg-secondary border border-border p-1 text-xs font-semibold">
                <button type="button" @click="tab = 'student'"
                    :class="tab === 'student' ? 'bg-primary text-primary-foreground' : 'text-muted-foreground'"
                    class="px-3.5 py-1.5 rounded-full transition cursor-pointer">
                    Siswa / Alumni
                </button>
                <button type="button" @click="tab = 'teacher'"
                    :class="tab === 'teacher' ? 'bg-primary text-primary-foreground' : 'text-muted-foreground'"
                    class="px-3.5 py-1.5 rounded-full transition cursor-pointer">
                    Guru Produktif
                </button>
            </div>
        </div>

        <form x-show="tab === 'student'" method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            @csrf
            <input type="hidden" name="role" value="student">
            <div>
                <x-ui.label>Nama Lengkap</x-ui.label>
                <x-ui.input type="text" name="name" value="{{ old('name') }}" required />
            </div>
            <div>
                <x-ui.label>NISN (10 Digit)</x-ui.label>
                <x-ui.input type="text" name="nisn" maxlength="10" value="{{ old('nisn') }}" required />
            </div>
            <div>
                <x-ui.label>Kata Sandi Awal</x-ui.label>
                <x-ui.input type="password" name="password" minlength="8" required />
            </div>
            <div>
                <x-ui.label>Jurusan</x-ui.label>
                <x-ui.select name="major_id" required>
                    @foreach ($majors as $major)
                        <option value="{{ $major->id }}">{{ $major->code }} &mdash; {{ $major->name }}</option>
                    @endforeach
                </x-ui.select>
            </div>
            <div>
                <x-ui.label>Angkatan / Tahun Masuk</x-ui.label>
                <x-ui.input type="number" name="cohort_year" value="{{ old('cohort_year', date('Y')) }}" required />
            </div>
            <div>
                <x-ui.label>Tingkat / Status</x-ui.label>
                <x-ui.select name="current_grade" required>
                    <option value="XI">Kelas XI</option>
                    <option value="XII" selected>Kelas XII</option>
                    <option value="ALUMNI">ALUMNI</option>
                </x-ui.select>
            </div>
            <div>
                <x-ui.label>Tanggal Lahir (Opsional)</x-ui.label>
                <x-ui.input type="date" name="birth_date" value="{{ old('birth_date') }}" />
            </div>
            <div>
                <x-ui.label>Email Pribadi (Opsional)</x-ui.label>
                <x-ui.input type="email" name="email" value="{{ old('email') }}" />
            </div>
            <div class="flex items-end">
                <x-ui.button type="submit" variant="primary" size="lg" class="w-full" data-motion-press>
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                    <span>Simpan Akun Siswa</span>
                </x-ui.button>
            </div>
        </form>

        <form x-show="tab === 'teacher'" x-cloak method="POST" action="{{ route('admin.users.store') }}" class="space-y-4 text-xs">
            @csrf
            <input type="hidden" name="role" value="teacher">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <x-ui.label>Nama Guru</x-ui.label>
                    <x-ui.input type="text" name="name" value="{{ old('name') }}" required />
                </div>
                <div>
                    <x-ui.label>Email Sekolah</x-ui.label>
                    <x-ui.input type="email" name="email" value="{{ old('email') }}" required />
                </div>
                <div>
                    <x-ui.label>Kata Sandi Awal</x-ui.label>
                    <x-ui.input type="password" name="password" minlength="8" required />
                </div>
            </div>
            <div>
                <p class="font-semibold text-foreground mb-2">Jurusan Binaan (Wajib pilih minimal 1)</p>
                <div class="flex flex-wrap gap-3">
                    @foreach ($majors as $major)
                        <label class="inline-flex items-center gap-2 rounded-full bg-secondary px-3 py-1.5 text-foreground">
                            <input type="checkbox" name="major_ids[]" value="{{ $major->id }}" class="rounded border-border text-primary">
                            <span>{{ $major->code }} &mdash; {{ $major->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="flex justify-end">
                <x-ui.button type="submit" variant="primary" size="lg" data-motion-press>
                    Simpan Akun Guru
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>

    {{-- Filter & Tabel Pengguna --}}
    <form method="GET" action="{{ route('admin.users.index') }}" class="rounded-2xl bg-secondary border border-border p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau NISN..."
            aria-label="Cari pengguna"
            class="sm:col-span-2 rounded-full bg-card border border-border px-4 py-2 text-foreground placeholder:text-muted-foreground focus:border-primary">
        <select name="role" aria-label="Filter role" class="rounded-full bg-card border border-border px-4 py-2 text-foreground focus:border-primary">
            <option value="">Semua Role</option>
            @foreach ($roles as $role)
                <option value="{{ $role->value }}" @selected(request('role') === $role->value)>{{ ucfirst($role->value) }}</option>
            @endforeach
        </select>
        <x-ui.button type="submit" variant="primary" size="md" data-motion-press>
            <i data-lucide="search" class="h-3.5 w-3.5"></i>
            <span>Filter Pengguna</span>
        </x-ui.button>
    </form>

    <x-ui.table data-motion-reveal>
        <x-slot:head>
            <tr>
                <th class="px-5 py-3 font-semibold">Nama</th>
                <th class="px-5 py-3 font-semibold">Role</th>
                <th class="px-5 py-3 font-semibold">Identitas</th>
                <th class="px-5 py-3 font-semibold">Jurusan / Kelas</th>
                <th class="px-5 py-3 font-semibold">Status</th>
                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </x-slot:head>
        @forelse ($users as $item)
            <tr>
                <td class="px-5 py-3 font-semibold text-foreground">{{ $item->name }}</td>
                <td class="px-5 py-3">
                    <x-ui.badge variant="secondary">{{ $item->role->value }}</x-ui.badge>
                </td>
                <td class="px-5 py-3 text-muted-foreground">
                    @if ($item->nisn) <span class="font-mono">NISN: {{ $item->nisn }}</span><br> @endif
                    @if ($item->email) <span>{{ $item->email }}</span> @endif
                </td>
                <td class="px-5 py-3 text-muted-foreground">
                    @if ($item->studentProfile)
                        {{ $item->studentProfile->major?->code }} &middot; {{ $item->studentProfile->current_grade }} ({{ $item->studentProfile->cohort_year }})
                    @elseif ($item->assignedMajors->isNotEmpty())
                        Binaan: {{ $item->assignedMajors->pluck('code')->implode(', ') }}
                    @else
                        Tata Usaha
                    @endif
                </td>
                <td class="px-5 py-3">
                    <x-ui.badge :variant="$item->is_active ? 'accent' : 'destructive'">
                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                    </x-ui.badge>
                </td>
                <td class="px-5 py-3 text-right">
                    @if ($item->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.toggle-active', $item) }}">
                            @csrf
                            <x-ui.button type="submit" variant="outline" size="sm">
                                {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </x-ui.button>
                        </form>
                    @else
                        <span class="text-muted-foreground">Akun Anda</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-5 py-8 text-center text-muted-foreground">Tidak ada pengguna yang sesuai filter.</td>
            </tr>
        @endforelse
    </x-ui.table>

    <div>
        {{ $users->links() }}
    </div>
</div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Manajemen Kelulusan & Batch Lock')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('admin.dashboard')" variant="outline" size="md">
        Dashboard TU
    </x-ui.button>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <x-ui.badge variant="accent">Administrasi Kelulusan</x-ui.badge>
        <h1 class="text-2xl font-bold text-foreground mt-1.5">Manajemen Kelulusan &amp; SKL</h1>
    </div>

    @if (session('issued_pins'))
        <x-ui.alert variant="info" class="p-5 space-y-2 bg-white">
            <h2 class="font-bold text-foreground text-sm">PIN Akses Baru Dibuat (Catat / Bagikan ke Siswa)</h2>
            <ul class="text-xs text-muted-foreground space-y-1">
                @foreach (session('issued_pins') as $item)
                    <li>{{ $item['name'] }} (NISN: {{ $item['nisn'] }}) &mdash; SKL: {{ $item['skl_number'] ?? '-' }} &mdash; PIN: <strong class="text-foreground">{{ $item['pin'] ?? '(Sudah ada sebelumnya)' }}</strong></li>
                @endforeach
            </ul>
        </x-ui.alert>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <form method="POST" action="{{ route('admin.graduations.store') }}" class="bg-white rounded-none border border-slate-300 p-6 space-y-4">
            @csrf
            <h2 class="font-bold text-base text-foreground">Input / Perbarui Data Kelulusan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="sm:col-span-2">
                    <x-ui.label>Siswa</x-ui.label>
                    <x-ui.select name="student_profile_id" required>
                        @foreach ($eligibleStudents as $studentProfile)
                            <option value="{{ $studentProfile->id }}">
                                {{ $studentProfile->user->name }} ({{ $studentProfile->user->nisn }}) - {{ $studentProfile->major->code }}
                            </option>
                        @endforeach
                    </x-ui.select>
                </div>
                <div>
                    <x-ui.label>Tahun Lulus</x-ui.label>
                    <x-ui.input type="number" name="graduation_year" value="{{ date('Y') }}" required />
                </div>
                <div>
                    <x-ui.label>Nomor SKL</x-ui.label>
                    <x-ui.input type="text" name="skl_number" placeholder="421.5/001/SMK/2026" />
                </div>
                <div>
                    <x-ui.label>Status</x-ui.label>
                    <x-ui.select name="graduation_status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
                <div>
                    <x-ui.label>Predikat</x-ui.label>
                    <x-ui.input type="text" name="predicate" placeholder="Sangat Memuaskan" />
                </div>
                <div>
                    <x-ui.label>Jadwal Rilis (published_at)</x-ui.label>
                    <x-ui.input type="datetime-local" name="published_at" />
                </div>
                <div>
                    <x-ui.label>PIN 6-Digit (Opsional)</x-ui.label>
                    <x-ui.input type="text" name="plain_pin" maxlength="6" placeholder="Otomatis jika kosong" />
                </div>
            </div>
            <x-ui.button type="submit" variant="primary" size="lg" data-motion-press>
                Simpan Data Kelulusan
            </x-ui.button>
        </form>

        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.graduations.lock-batch') }}" class="bg-white rounded-none border border-slate-300 p-6 space-y-4">
                @csrf
                <h2 class="font-bold text-base text-foreground">Kunci Permanen Batch Kelulusan</h2>
                <p class="text-xs text-muted-foreground">Mengubah siswa berstatus <strong class="text-foreground">Lulus</strong> menjadi <strong class="text-foreground">ALUMNI</strong>, menghasilkan SHA-256 snapshot, dan mengunci karya/sertifikat terverifikasi.</p>
                <div class="flex items-center gap-3">
                    <x-ui.input type="number" name="graduation_year" value="{{ date('Y') }}" required class="w-32" />
                    <x-ui.button type="submit" variant="primary" size="lg" data-motion-press>
                        Kunci Batch Kelulusan
                    </x-ui.button>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.graduations.import-csv') }}" enctype="multipart/form-data" class="bg-white rounded-none border border-slate-300 p-6 space-y-3">
                @csrf
                <h2 class="font-bold text-foreground text-sm">Impor CSV Kelulusan (nisn,tahun,no_skl,status,predikat,published_at)</h2>
                <input type="file" name="csv_file" accept=".csv,.txt" required class="w-full text-xs text-muted-foreground">
                <x-ui.button type="submit" variant="outline" size="md">Impor CSV</x-ui.button>
            </form>

            <form method="POST" action="{{ route('admin.graduations.assets') }}" enctype="multipart/form-data" class="bg-white rounded-none border border-slate-300 p-6 space-y-3">
                @csrf
                <h2 class="font-bold text-foreground text-sm">Aset TTD &amp; Stempel Kepala Sekolah (Storage Privat)</h2>
                <div class="grid grid-cols-2 gap-3 text-xs text-muted-foreground">
                    <div>
                        <x-ui.label>TTD Kepsek (PNG)</x-ui.label>
                        <input type="file" name="signature" accept="image/png,image/jpeg">
                    </div>
                    <div>
                        <x-ui.label>Stempel Sekolah (PNG)</x-ui.label>
                        <input type="file" name="stamp" accept="image/png,image/jpeg">
                    </div>
                </div>
                <x-ui.button type="submit" variant="outline" size="md">Unggah Aset SKL</x-ui.button>
            </form>
        </div>
    </div>

    <x-ui.table>
        <x-slot:head>
            <tr>
                <th class="px-5 py-3 font-semibold">Siswa</th>
                <th class="px-5 py-3 font-semibold">Jurusan / Tahun</th>
                <th class="px-5 py-3 font-semibold">No. SKL</th>
                <th class="px-5 py-3 font-semibold">Status</th>
                <th class="px-5 py-3 font-semibold">Rilis</th>
                <th class="px-5 py-3 font-semibold">Kunci</th>
            </tr>
        </x-slot:head>
        @foreach ($records as $record)
            <tr>
                <td class="px-5 py-3 font-semibold text-foreground">{{ $record->studentProfile->user->name }}</td>
                <td class="px-5 py-3 text-muted-foreground">{{ $record->studentProfile->major->code }} / {{ $record->graduation_year }}</td>
                <td class="px-5 py-3 text-muted-foreground">{{ $record->skl_number ?? '-' }}</td>
                <td class="px-5 py-3 text-foreground">{{ $record->graduation_status->label() }}</td>
                <td class="px-5 py-3 text-muted-foreground">{{ $record->published_at?->format('d M Y H:i') ?? 'Belum dijadwalkan' }}</td>
                <td class="px-5 py-3">
                    @if ($record->locked_at)
                        <x-ui.badge variant="ink">Terkunci</x-ui.badge>
                    @else
                        <x-ui.badge variant="outline">Draft</x-ui.badge>
                    @endif
                </td>
            </tr>
        @endforeach
    </x-ui.table>
</div>
@endsection

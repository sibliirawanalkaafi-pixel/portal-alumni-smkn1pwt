@extends('layouts.app')

@section('title', 'Manajemen Kelulusan & Batch Lock')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Manajemen Kelulusan &amp; SKL</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-indigo-600 hover:underline">&larr; Dashboard TU</a>
    </div>

    @if (session('issued_pins'))
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 space-y-2">
            <h2 class="font-bold text-amber-900 text-sm">PIN Akses Baru Dibuat (Catat / Bagikan ke Siswa)</h2>
            <ul class="text-xs text-amber-800 space-y-1">
                @foreach (session('issued_pins') as $item)
                    <li>{{ $item['name'] }} (NISN: {{ $item['nisn'] }}) &mdash; SKL: {{ $item['skl_number'] ?? '-' }} &mdash; PIN: <strong>{{ $item['pin'] ?? '(Sudah ada sebelumnya)' }}</strong></li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <form method="POST" action="{{ route('admin.graduations.store') }}" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            @csrf
            <h2 class="font-bold text-slate-900">Input / Perbarui Data Kelulusan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="sm:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1">Siswa</label>
                    <select name="student_profile_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        @foreach ($eligibleStudents as $studentProfile)
                            <option value="{{ $studentProfile->id }}">
                                {{ $studentProfile->user->name }} ({{ $studentProfile->user->nisn }}) - {{ $studentProfile->major->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Tahun Lulus</label>
                    <input type="number" name="graduation_year" value="{{ date('Y') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Nomor SKL</label>
                    <input type="text" name="skl_number" placeholder="421.5/001/SMK/2026" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Status</label>
                    <select name="graduation_status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Predikat</label>
                    <input type="text" name="predicate" placeholder="Sangat Memuaskan" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Jadwal Rilis (published_at)</label>
                    <input type="datetime-local" name="published_at" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">PIN 6-Digit (Opsional)</label>
                    <input type="text" name="plain_pin" maxlength="6" placeholder="Otomatis jika kosong" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold cursor-pointer">Simpan Data Kelulusan</button>
        </form>

        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.graduations.lock-batch') }}" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                @csrf
                <h2 class="font-bold text-slate-900">Kunci Permanen Batch Kelulusan</h2>
                <p class="text-xs text-slate-600">Mengubah siswa berstatus <strong>Lulus</strong> menjadi <strong>ALUMNI</strong>, menghasilkan SHA-256 snapshot, dan mengunci karya/sertifikat terverifikasi.</p>
                <div class="flex items-center gap-3">
                    <input type="number" name="graduation_year" value="{{ date('Y') }}" required class="w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">
                        Kunci Batch Kelulusan
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.graduations.import-csv') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
                @csrf
                <h2 class="font-bold text-slate-900 text-sm">Impor CSV Kelulusan (nisn,tahun,no_skl,status,predikat,published_at)</h2>
                <input type="file" name="csv_file" accept=".csv,.txt" required class="w-full text-sm">
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold cursor-pointer">Impor CSV</button>
            </form>

            <form method="POST" action="{{ route('admin.graduations.assets') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
                @csrf
                <h2 class="font-bold text-slate-900 text-sm">Aset TTD &amp; Stempel Kepala Sekolah (Storage Privat)</h2>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <label class="block mb-1 font-medium">TTD Kepsek (PNG)</label>
                        <input type="file" name="signature" accept="image/png,image/jpeg">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Stempel Sekolah (PNG)</label>
                        <input type="file" name="stamp" accept="image/png,image/jpeg">
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold cursor-pointer">Unggah Aset SKL</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Siswa</th>
                    <th class="px-4 py-3">Jurusan / Tahun</th>
                    <th class="px-4 py-3">No. SKL</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Rilis</th>
                    <th class="px-4 py-3">Kunci</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($records as $record)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $record->studentProfile->user->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $record->studentProfile->major->code }} / {{ $record->graduation_year }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $record->skl_number ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $record->graduation_status->label() }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $record->published_at?->format('d M Y H:i') ?? 'Belum dijadwalkan' }}</td>
                        <td class="px-4 py-3">
                            @if ($record->locked_at)
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Terkunci</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">Draft</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Laporan & Ekspor Data — Admin TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('dashboard_cta')
    <button type="button" onclick="window.print()"
        class="inline-flex items-center gap-2 border border-slate-300 bg-white hover:bg-[#f2f6fb] text-[#0f172a] px-4 py-2 text-xs font-semibold transition cursor-pointer">
        <span>Cetak Laporan</span>
    </button>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <x-ui.badge variant="default">Pelaporan Tata Usaha</x-ui.badge>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a] mt-1.5">Laporan Akademik, Tracer &amp; Karya</h1>
        <p class="text-sm text-[#64748b] mt-1">Rekapitulasi data siswa, kelulusan SKL, sebaran karir alumni, serta unduhan CSV resmi.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-6 border border-slate-300 bg-slate-300 gap-px">
        <div class="bg-white p-5">
            <p class="text-xs text-[#64748b]">Siswa / Alumni</p>
            <p class="text-2xl font-bold text-[#0f172a] mt-1">{{ $summary['students'] }}</p>
        </div>
        <div class="bg-white p-5">
            <p class="text-xs text-[#64748b]">Guru Pembimbing</p>
            <p class="text-2xl font-bold text-[#0f172a] mt-1">{{ $summary['teachers'] }}</p>
        </div>
        <div class="bg-white p-5">
            <p class="text-xs text-[#64748b]">Lulusan SKL</p>
            <p class="text-2xl font-bold text-[#16a34a] mt-1">{{ $summary['graduated'] }}</p>
        </div>
        <div class="bg-white p-5">
            <p class="text-xs text-[#64748b]">Karya Aktif</p>
            <p class="text-2xl font-bold text-[#0084f4] mt-1">{{ $summary['works_approved'] }}</p>
        </div>
        <div class="bg-white p-5">
            <p class="text-xs text-[#64748b]">Di-Take Down</p>
            <p class="text-2xl font-bold text-rose-600 mt-1">{{ $summary['works_taken_down'] }}</p>
        </div>
        <div class="bg-white p-5">
            <p class="text-xs text-[#64748b]">Sertifikat Valid</p>
            <p class="text-2xl font-bold text-[#0f172a] mt-1">{{ $summary['certificates_verified'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 border border-slate-300 bg-slate-300 gap-px">
        <div class="bg-white p-6 space-y-3 flex flex-col justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">CSV Ekspor</span>
                <h2 class="text-base font-bold text-[#0f172a]">Laporan Alumni &amp; Tracer Study</h2>
                <p class="text-xs text-[#64748b]">Berisi NISN, nama, jurusan, angkatan, status karir, dan instansi/kampus tujuan.</p>
            </div>
            <a href="{{ route('admin.reports.export', ['type' => 'alumni']) }}"
                class="inline-flex items-center justify-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2.5 text-xs font-semibold transition">
                <i data-lucide="download" class="h-3.5 w-3.5"></i>
                <span>Unduh CSV Alumni</span>
            </a>
        </div>

        <div class="bg-white p-6 space-y-3 flex flex-col justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold uppercase tracking-wider text-[#16a34a]">CSV Ekspor</span>
                <h2 class="text-base font-bold text-[#0f172a]">Laporan Kelulusan &amp; SKL</h2>
                <p class="text-xs text-[#64748b]">Berisi NISN, nama, tahun lulus, nomor SKL, predikat, dan kode verifikasi ULID.</p>
            </div>
            <a href="{{ route('admin.reports.export', ['type' => 'kelulusan']) }}"
                class="inline-flex items-center justify-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2.5 text-xs font-semibold transition">
                <i data-lucide="download" class="h-3.5 w-3.5"></i>
                <span>Unduh CSV Kelulusan</span>
            </a>
        </div>

        <div class="bg-white p-6 space-y-3 flex flex-col justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold uppercase tracking-wider text-[#64748b]">CSV Ekspor</span>
                <h2 class="text-base font-bold text-[#0f172a]">Laporan Galeri Karya &amp; Statistik</h2>
                <p class="text-xs text-[#64748b]">Berisi judul karya, pembuat, status moderasi/take down, jumlah dilihat, dan suka.</p>
            </div>
            <a href="{{ route('admin.reports.export', ['type' => 'karya']) }}"
                class="inline-flex items-center justify-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2.5 text-xs font-semibold transition">
                <i data-lucide="download" class="h-3.5 w-3.5"></i>
                <span>Unduh CSV Karya</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="border border-slate-300 bg-white">
            <div class="px-5 py-3.5 border-b border-slate-300 bg-[#fafbfc]">
                <h2 class="text-sm font-bold text-[#0f172a]">Rekapitulasi per Kompetensi Keahlian</h2>
            </div>
            <table class="w-full text-left text-xs border-collapse">
                <thead class="border-b border-slate-300 text-[#64748b]">
                    <tr>
                        <th class="px-4 py-2.5">Jurusan</th>
                        <th class="px-4 py-2.5 text-right">Siswa/Alumni</th>
                        <th class="px-4 py-2.5 text-right">Total Karya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($majors as $major)
                        <tr>
                            <td class="px-4 py-2.5 font-semibold text-[#0f172a]">{{ $major->code }} — {{ $major->name }}</td>
                            <td class="px-4 py-2.5 text-right">{{ $major->student_profiles_count }}</td>
                            <td class="px-4 py-2.5 text-right">{{ $major->portfolio_items_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border border-slate-300 bg-white">
            <div class="px-5 py-3.5 border-b border-slate-300 bg-[#fafbfc]">
                <h2 class="text-sm font-bold text-[#0f172a]">Sebaran Status Karir (Tracer Study)</h2>
            </div>
            <dl class="divide-y divide-slate-200 text-xs">
                @foreach ($careerStats as $label => $count)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <dt class="font-semibold text-[#0f172a]">{{ $label }}</dt>
                        <dd class="font-bold text-[#0084f4]">{{ $count }} orang</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</div>
@endsection

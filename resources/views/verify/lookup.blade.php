@extends('layouts.app')

@section('title', 'Verifikasi Kredensial SKL HRD — SMK Negeri 1 Purwokerto')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('hero_header')
<x-public.page-hero
    active="cek-kelulusan"
    title="Verifikasi Kredensial SKL HRD"
    subtitle="Gerbang validasi keaslian Surat Keterangan Lulus (SKL) Digital dan sertifikat kompetensi lulusan SMK Negeri 1 Purwokerto."
/>
@endsection

@section('content')
<div class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300">
        <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full">
            <span class="bg-slate-300"></span>
            <span class="bg-[#0084f4]"></span>
            <span class="bg-pink-400"></span>
            <span class="bg-violet-400"></span>
            <span class="bg-[#16a34a]"></span>
            <span class="bg-amber-400"></span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
            <div data-motion-reveal class="lg:col-span-5 p-8 sm:p-12 bg-[#fafbfc] flex flex-col justify-between gap-8">
                <div class="space-y-3">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0084f4]">
                        <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                        <span>Verifikasi Resmi HRD &amp; Perguruan Tinggi</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0f172a] tracking-tight">Cek Keaslian SKL Digital</h2>
                    <p class="text-sm text-[#64748b] leading-relaxed">
                        Masukkan kode verifikasi 26-karakter (ULID) yang tercetak di bawah QR Code pada dokumen SKL siswa untuk memvalidasi keabsahan kelulusan secara langsung.
                    </p>
                </div>

                <div class="border border-slate-300 bg-white divide-y divide-slate-200 text-xs">
                    <div class="px-4 py-3.5 flex items-start gap-3">
                        <span class="font-bold text-[#0084f4] shrink-0">01</span>
                        <div>
                            <p class="font-semibold text-[#0f172a]">Integritas Kriptografi SHA-256</p>
                            <p class="text-[#64748b] mt-0.5">Snapshot data kelulusan dikunci permanen oleh Tata Usaha sekolah saat SKL diterbitkan.</p>
                        </div>
                    </div>
                    <div class="px-4 py-3.5 flex items-start gap-3">
                        <span class="font-bold text-[#0084f4] shrink-0">02</span>
                        <div>
                            <p class="font-semibold text-[#0f172a]">Kepatuhan Privasi UU PDP</p>
                            <p class="text-[#64748b] mt-0.5">Hanya menampilkan nama, jurusan, status lulus, nomor SKL, dan sertifikat terverifikasi tanpa NISN atau tanggal lahir.</p>
                        </div>
                    </div>
                    <div class="px-4 py-3.5 flex items-start gap-3">
                        <span class="font-bold text-[#0084f4] shrink-0">03</span>
                        <div>
                            <p class="font-semibold text-[#0f172a]">Pindai QR atau Input Manual</p>
                            <p class="text-[#64748b] mt-0.5">Pemindaian kamera langsung membuka halaman hasil, atau ketik kode 26 karakter pada kolom di samping.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div data-motion-reveal class="lg:col-span-7 p-8 sm:p-12 lg:p-14 bg-white flex flex-col justify-center space-y-6">
                <form method="POST" action="{{ route('verify.lookup.submit') }}" class="w-full space-y-5"
                    x-data="{ code: @js(old('verification_code', '')) }">
                    @csrf
                    <div class="space-y-2">
                        <x-ui.label for="verification_code">Kode Verifikasi (26 Karakter ULID)</x-ui.label>
                        <x-ui.input id="verification_code" name="verification_code" type="text" maxlength="40"
                            x-model="code" required autofocus
                            placeholder="Contoh: 01JSMKN1ALUMNI2025VERIF001"
                            class="rounded-none! bg-[#fafbfc]! border-slate-300! py-3 text-sm tracking-wide" />
                        @error('verification_code')
                            <p class="text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#64748b] pt-1">
                            <span>Contoh kode uji:</span>
                            <button type="button" @click="code = '01JSMKN1ALUMNI2025VERIF001'"
                                class="px-2.5 py-1 border border-slate-300 bg-[#fafbfc] hover:border-[#0084f4] hover:text-[#0084f4] font-semibold text-[#0f172a] transition cursor-pointer">
                                01JSMKN1ALUMNI2025VERIF001
                            </button>
                        </div>
                    </div>

                    <button type="submit" data-motion-press
                        class="w-full inline-flex items-center justify-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-6 py-3.5 text-xs sm:text-sm font-semibold transition cursor-pointer">
                        <i data-lucide="search" class="h-4 w-4"></i>
                        <span>Periksa Kredensial SKL</span>
                    </button>
                </form>

                <div class="border border-slate-300 bg-[#fafbfc] p-5 space-y-2.5 text-xs text-[#64748b]">
                    <p class="font-bold text-[#0f172a] uppercase tracking-wider">Panduan Membaca QR Code SKL</p>
                    <ul class="space-y-1.5">
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-3.5 w-3.5 text-[#16a34a] shrink-0 mt-0.5"></i>
                            <span>Pindai QR Code pada pojok kiri bawah dokumen SKL PDF untuk langsung membuka halaman verifikasi resmi.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-3.5 w-3.5 text-[#16a34a] shrink-0 mt-0.5"></i>
                            <span>Jika pemindaian kamera tidak tersedia, ketik 26 karakter kode verifikasi yang tercetak di bawah QR Code.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-3.5 w-3.5 text-[#16a34a] shrink-0 mt-0.5"></i>
                            <span>Halaman ini bersifat privat (`noindex`) dan dilindungi pembatasan akses untuk mencegah pemindaian otomatis.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-300 grid grid-cols-1 md:grid-cols-3 bg-slate-300 gap-px">
            <div class="bg-white p-6 sm:p-8 space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">Untuk Tim HRD</span>
                <h3 class="text-sm font-bold text-[#0f172a]">Validasi Rekrutmen Cepat</h3>
                <p class="text-xs text-[#64748b] leading-relaxed">Pastikan status kelulusan dan sertifikat kompetensi LSP pelamar asli dari arsip sekolah.</p>
            </div>
            <div class="bg-white p-6 sm:p-8 space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-wider text-[#16a34a]">Untuk Perguruan Tinggi</span>
                <h3 class="text-sm font-bold text-[#0f172a]">Verifikasi Daftar Ulang</h3>
                <p class="text-xs text-[#64748b] leading-relaxed">Cocokkan nomor SKL dan predikat kelulusan mahasiswa baru sebelum ijazah fisik terbit.</p>
            </div>
            <div class="bg-white p-6 sm:p-8 space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Tautan Terkait</span>
                <h3 class="text-sm font-bold text-[#0f172a]">Cek Kelulusan Siswa</h3>
                <p class="text-xs text-[#64748b] leading-relaxed">
                    Siswa/alumni ingin mengunduh SKL PDF? <a href="{{ route('cek-kelulusan.show') }}" class="font-semibold text-[#0084f4] hover:underline">Buka Gate Kelulusan &rarr;</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Verifikasi Kredensial SKL HRD — SMK Negeri 1 Nusantara')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-6">
    <x-ui.card data-motion-reveal variant="elevated" padding="lg" class="space-y-6">
        <div class="space-y-2">
            <x-ui.badge variant="default">
                <i data-lucide="shield-check" class="h-3 w-3"></i>
                <span>Verifikasi Resmi HRD &amp; Perguruan Tinggi</span>
            </x-ui.badge>
            <h1 class="text-2xl font-bold text-[#0f172a]">Cek Keaslian SKL Digital</h1>
            <p class="text-sm text-[#64748b] leading-relaxed">
                Masukkan kode verifikasi 26-karakter (ULID) yang tertera di bawah QR Code pada Surat Keterangan Lulus siswa untuk memvalidasi keabsahan data.
            </p>
        </div>

        <form method="POST" action="{{ route('verify.lookup.submit') }}" class="space-y-4">
            @csrf
            <div>
                <x-ui.label for="verification_code">Kode Verifikasi (26 Karakter ULID)</x-ui.label>
                <x-ui.input id="verification_code" name="verification_code" type="text" maxlength="40"
                    value="{{ old('verification_code') }}" required autofocus
                    placeholder="Contoh: 01JSMKN1ALUMNI2025VERIF001"
                    class="font-mono" />
            </div>

            <x-ui.button type="submit" variant="default" size="lg" class="w-full" data-motion-press>
                <i data-lucide="search" class="h-3.5 w-3.5"></i>
                <span>Periksa Kredensial SKL</span>
            </x-ui.button>
        </form>

        <x-ui.card variant="ice" padding="sm" class="space-y-2 text-xs text-[#64748b]">
            <h2 class="font-bold text-[#0f172a]">Panduan Membaca QR Code SKL</h2>
            <ul class="list-disc pl-4 space-y-1">
                <li>Pindai QR Code pada pojok dokumen SKL PDF untuk langsung membuka halaman verifikasi resmi.</li>
                <li>Jika pemindaian kamera tidak tersedia, ketik 26 karakter kode verifikasi yang tercetak di bawah QR Code.</li>
                <li>Sesuai UU PDP, halaman verifikasi hanya menampilkan nama, jurusan, status lulus, nomor SKL, dan sertifikat terverifikasi tanpa NISN atau tanggal lahir.</li>
            </ul>
        </x-ui.card>
    </x-ui.card>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — Minta Reset ke TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300">
        <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
            <div class="lg:col-span-5 p-8 sm:p-12 bg-[#fafbfc] flex flex-col justify-between gap-8">
                <div class="space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">Layanan Akun Tata Usaha</span>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a] tracking-tight">Lupa Kata Sandi Portal</h1>
                    <p class="text-sm text-[#64748b] leading-relaxed">
                        Demi keamanan akun sekolah dan kepatuhan UU PDP, reset kata sandi diproses langsung oleh petugas Tata Usaha (TU) SMK Negeri 1 Purwokerto.
                    </p>
                </div>

                <div class="border border-slate-300 bg-white divide-y divide-slate-200 text-xs">
                    <div class="px-4 py-3 flex items-center gap-3">
                        <span class="font-bold text-[#0084f4]">01</span>
                        <span class="text-[#475569]">Kirim permintaan menggunakan NISN 10 digit atau Email akun Anda.</span>
                    </div>
                    <div class="px-4 py-3 flex items-center gap-3">
                        <span class="font-bold text-[#0084f4]">02</span>
                        <span class="text-[#475569]">Admin TU memverifikasi identitas Anda dan membuat kata sandi sementara.</span>
                    </div>
                    <div class="px-4 py-3 flex items-center gap-3">
                        <span class="font-bold text-[#0084f4]">03</span>
                        <span class="text-[#475569]">Ambil kata sandi sementara di ruang TU atau melalui wali kelas Anda.</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 p-8 sm:p-12 lg:p-14 bg-white flex flex-col justify-center space-y-6">
                <form method="POST" action="{{ route('password.request.store') }}" class="w-full space-y-5">
                    @csrf
                    <div class="space-y-1.5">
                        <x-ui.label for="identifier">NISN (10 Digit) atau Email Terdaftar</x-ui.label>
                        <x-ui.input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required autofocus
                            placeholder="Contoh: 0081234561 atau nama@gmail.com" />
                        @error('identifier') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <x-ui.label for="requester_name">Nama Lengkap Pemohon</x-ui.label>
                        <x-ui.input id="requester_name" name="requester_name" type="text" value="{{ old('requester_name') }}" required
                            placeholder="Sesuai data siswa / guru di sekolah" />
                        @error('requester_name') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <x-ui.label for="reason">Keterangan / Kelas / Jurusan (Opsional)</x-ui.label>
                        <x-ui.textarea id="reason" name="reason" rows="3" placeholder="Contoh: XII RPL 1, lupa kata sandi setelah ganti perangkat">{{ old('reason') }}</x-ui.textarea>
                        @error('reason') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <a href="{{ route('login') }}" class="text-xs font-semibold text-[#64748b] hover:text-[#0f172a] transition">
                            &larr; Kembali ke Masuk Portal
                        </a>
                        <button type="submit" data-motion-press
                            class="bg-[#0f172a] hover:bg-[#0084f4] text-white px-6 py-3 text-xs sm:text-sm font-semibold transition cursor-pointer">
                            Kirim Permintaan ke TU
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Cek Kelulusan & Unduh SKL Digital')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('hero_header')
<x-public.page-hero
    active="cek-kelulusan"
    title="Cek Kelulusan & SKL Digital"
    subtitle="Masukkan NISN (10 digit), PIN 6-digit dari Tata Usaha, dan Tanggal Lahir Anda untuk mengunduh SKL resmi ber-QR."
/>
@endsection

@section('content')
<div x-data="{ showPreview: false }" class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300 grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
        <div data-motion-reveal class="lg:col-span-5 p-8 sm:p-12 bg-[#fafbfc] flex flex-col justify-between gap-8">
            <div class="space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">Gate Kelulusan Resmi</span>
                <h2 class="text-2xl font-bold text-[#0f172a]">Verifikasi Data Kelulusan</h2>
                <p class="text-sm text-[#64748b] leading-relaxed">
                    Gunakan kombinasi NISN (10 digit), PIN akses 6-digit dari Tata Usaha, dan tanggal lahir yang terdaftar pada sistem sekolah.
                </p>
            </div>

            @if ($verifiedRecord)
                <div class="border border-slate-300 bg-white">
                    <div class="px-5 py-3.5 border-b border-slate-300 bg-[#fafbfc] flex items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-[#0f172a]">Hasil Verifikasi</h3>
                        <x-ui.badge :variant="$verifiedRecord->graduation_status->value === 'passed' ? 'default' : 'destructive'">
                            {{ $verifiedRecord->graduation_status->label() }}
                        </x-ui.badge>
                    </div>
                    <dl class="divide-y divide-slate-200 text-xs sm:text-sm">
                        <div class="px-5 py-2.5 flex items-center justify-between gap-4">
                            <dt class="text-[#64748b]">Nama</dt>
                            <dd class="font-semibold text-[#0f172a] text-right">{{ $verifiedRecord->studentProfile->user->name }}</dd>
                        </div>
                        <div class="px-5 py-2.5 flex items-center justify-between gap-4">
                            <dt class="text-[#64748b]">Kompetensi</dt>
                            <dd class="font-semibold text-[#0f172a] text-right">{{ $verifiedRecord->studentProfile->major->name }}</dd>
                        </div>
                        <div class="px-5 py-2.5 flex items-center justify-between gap-4">
                            <dt class="text-[#64748b]">Tahun Lulus</dt>
                            <dd class="font-semibold text-[#0f172a] text-right">{{ $verifiedRecord->graduation_year }}</dd>
                        </div>
                        @if ($verifiedRecord->skl_number)
                            <div class="px-5 py-2.5 flex items-center justify-between gap-4">
                                <dt class="text-[#64748b]">Nomor SKL</dt>
                                <dd class="font-semibold text-[#0f172a] text-right">{{ $verifiedRecord->skl_number }}</dd>
                            </div>
                        @endif
                    </dl>
                    @if ($verifiedRecord->graduation_status->value === 'passed')
                        <div class="p-4 border-t border-slate-300 bg-[#fafbfc] flex flex-wrap items-center gap-2">
                            <a href="{{ route('skl.download', ['download' => 1]) }}" data-motion-press
                                class="flex-1 inline-flex items-center justify-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2.5 text-xs font-semibold transition">
                                <i data-lucide="download" class="h-3.5 w-3.5"></i>
                                <span>Unduh SKL Digital (PDF)</span>
                            </a>
                            <button type="button" @click="showPreview = !showPreview"
                                class="inline-flex items-center justify-center gap-2 border border-slate-300 bg-white hover:bg-[#f2f6fb] text-[#0f172a] px-4 py-2.5 text-xs font-semibold transition cursor-pointer">
                                <span x-show="!showPreview" class="inline-flex items-center gap-2">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                    <span>Lihat Pratinjau</span>
                                </span>
                                <span x-show="showPreview" x-cloak class="inline-flex items-center gap-2">
                                    <i data-lucide="eye-off" class="h-3.5 w-3.5"></i>
                                    <span>Sembunyikan Pratinjau</span>
                                </span>
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <div class="border border-slate-300 bg-white divide-y divide-slate-200 text-xs">
                    <div class="px-4 py-3 flex items-center gap-3">
                        <span class="font-bold text-[#0084f4]">01</span>
                        <span class="text-[#475569]">Masukkan 10 digit NISN yang terdaftar di Dapodik sekolah.</span>
                    </div>
                    <div class="px-4 py-3 flex items-center gap-3">
                        <span class="font-bold text-[#0084f4]">02</span>
                        <span class="text-[#475569]">Gunakan PIN 6-digit resmi yang dibagikan Tata Usaha.</span>
                    </div>
                    <div class="px-4 py-3 flex items-center gap-3">
                        <span class="font-bold text-[#0084f4]">03</span>
                        <span class="text-[#475569]">Unduh dokumen SKL PDF ber-QR terenkripsi SHA-256.</span>
                    </div>
                </div>
            @endif
        </div>

        <div data-motion-reveal class="lg:col-span-7 p-8 sm:p-12 lg:p-14 bg-white flex flex-col justify-center space-y-5">
            @if (! empty($throttleMessage))
                <x-ui.alert variant="destructive">
                    {{ $throttleMessage }}
                </x-ui.alert>
            @endif

            <form method="POST" action="{{ route('cek-kelulusan.check') }}" class="w-full space-y-5">
                @csrf
                <div class="space-y-1.5">
                    <x-ui.label for="nisn">NISN (10 Digit)</x-ui.label>
                    <x-ui.input id="nisn" name="nisn" type="text" maxlength="10" value="{{ old('nisn') }}" placeholder="Contoh: 0079876543" class="rounded-none! bg-[#fafbfc]! border-slate-300!" required />
                    @error('nisn') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1.5">
                    <x-ui.label for="pin">PIN Akses (6 Digit)</x-ui.label>
                    <x-ui.input id="pin" name="pin" type="password" maxlength="6" placeholder="Masukkan 6 digit PIN" class="rounded-none! bg-[#fafbfc]! border-slate-300!" required />
                    @error('pin') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1.5">
                    <x-ui.label for="birth_date">Tanggal Lahir</x-ui.label>
                    <x-ui.input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" class="rounded-none! bg-[#fafbfc]! border-slate-300!" required />
                    @error('birth_date') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" data-motion-press
                    class="w-full inline-flex items-center justify-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-6 py-3.5 text-xs sm:text-sm font-semibold transition cursor-pointer">
                    <i data-lucide="search" class="h-4 w-4"></i>
                    <span>Periksa Status Kelulusan</span>
                </button>
            </form>
        </div>
    </div>

    @if ($verifiedRecord && $verifiedRecord->graduation_status->value === 'passed')
        <div id="preview-skl" x-show="showPreview" x-cloak x-transition class="max-w-[1360px] mx-auto border-x border-t border-slate-300 bg-[#f8fafc] p-6 sm:p-10 space-y-6">
            <div class="max-w-[820px] mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-300">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">Pratinjau Dokumen Resmi</span>
                    <h3 class="text-lg font-bold text-[#0f172a]">Surat Keterangan Lulus (SKL) Digital</h3>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="showPreview = false"
                        class="inline-flex items-center gap-2 border border-slate-300 bg-white hover:bg-[#f2f6fb] text-[#0f172a] px-4 py-2.5 text-xs font-semibold transition cursor-pointer">
                        <i data-lucide="eye-off" class="h-3.5 w-3.5"></i>
                        <span>Sembunyikan</span>
                    </button>
                    <a href="{{ route('skl.download') }}" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-2 border border-slate-300 bg-white hover:bg-[#f2f6fb] text-[#0f172a] px-4 py-2.5 text-xs font-semibold transition">
                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        <span>Buka di Tab Baru</span>
                    </a>
                    <a href="{{ route('skl.download', ['download' => 1]) }}" data-motion-press
                        class="inline-flex items-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-5 py-2.5 text-xs font-semibold transition">
                        <i data-lucide="download" class="h-3.5 w-3.5"></i>
                        <span>Unduh SKL Digital (PDF)</span>
                    </a>
                </div>
            </div>
            <div class="max-w-[820px] mx-auto border border-slate-300 bg-white overflow-hidden">
                <iframe
                    src="{{ route('skl.download') }}#view=FitH&toolbar=0&navpanes=0"
                    style="width: 100%; height: 1080px; border: 0; display: block; background: #ffffff;"
                    title="Pratinjau SKL Digital PDF">
                </iframe>
            </div>
        </div>
    @endif
</div>
@endsection

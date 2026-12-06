@extends('layouts.app')

@section('title', 'Cek Kelulusan & Unduh SKL Digital')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-xl mx-auto px-4 py-12 space-y-6">
    <div class="bg-white rounded-[28px] border border-slate-200/80 shadow-sm p-6 sm:p-8 relative overflow-hidden">
        <div class="absolute top-0 inset-x-0 h-1.5 tri-accent-bar"></div>
        <span class="inline-block px-2.5 py-0.5 rounded-full bg-red-50 text-red-600 text-[11px] font-bold mt-1">Gate Kelulusan Resmi</span>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-2">Cek Kelulusan &amp; SKL Digital</h1>
        <p class="text-sm text-slate-600 mt-1">Masukkan NISN (10 digit), PIN 6-digit dari Tata Usaha, dan Tanggal Lahir Anda.</p>

        @if (! empty($throttleMessage))
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ $throttleMessage }}
            </div>
        @endif

        <form method="POST" action="{{ route('cek-kelulusan.check') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="nisn" class="block text-xs font-bold text-slate-700 mb-1">NISN (10 Digit)</label>
                <input id="nisn" name="nisn" type="text" maxlength="10" value="{{ old('nisn') }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>
            <div>
                <label for="pin" class="block text-xs font-bold text-slate-700 mb-1">PIN Akses (6 Digit)</label>
                <input id="pin" name="pin" type="password" maxlength="6" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>
            <div>
                <label for="birth_date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Lahir</label>
                <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>
            <button type="submit" class="w-full rounded-full bg-blue-600 hover:bg-red-600 text-white font-semibold py-2.5 text-sm transition cursor-pointer">
                Periksa Status Kelulusan &rarr;
            </button>
        </form>
    </div>

    @if ($verifiedRecord)
        <div class="bg-white rounded-[28px] border border-blue-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-900">Hasil Verifikasi Kelulusan</h2>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $verifiedRecord->graduation_status->value === 'passed' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">
                    {{ $verifiedRecord->graduation_status->label() }}
                </span>
            </div>
            <dl class="text-sm space-y-1.5 text-slate-700">
                <div><dt class="inline text-slate-500">Nama:</dt> <dd class="inline font-semibold">{{ $verifiedRecord->studentProfile->user->name }}</dd></div>
                <div><dt class="inline text-slate-500">Kompetensi Keahlian:</dt> <dd class="inline font-semibold">{{ $verifiedRecord->studentProfile->major->name }}</dd></div>
                <div><dt class="inline text-slate-500">Tahun Lulus:</dt> <dd class="inline font-semibold">{{ $verifiedRecord->graduation_year }}</dd></div>
                @if ($verifiedRecord->skl_number)
                    <div><dt class="inline text-slate-500">Nomor SKL:</dt> <dd class="inline font-semibold">{{ $verifiedRecord->skl_number }}</dd></div>
                @endif
            </dl>
            @if ($verifiedRecord->graduation_status->value === 'passed')
                <a href="{{ route('skl.download') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-slate-950 hover:bg-blue-600 text-white text-xs font-semibold transition">
                    <span>Unduh SKL Digital (PDF)</span>
                    <span class="text-amber-400">&darr;</span>
                </a>
            @endif
        </div>
    @endif
</div>
@endsection

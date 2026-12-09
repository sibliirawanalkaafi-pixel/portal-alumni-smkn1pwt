@extends('layouts.app')

@section('title', 'Cek Kelulusan & Unduh SKL Digital')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-xl mx-auto px-4 py-12 space-y-6">
    <x-ui.card data-motion-reveal variant="elevated" padding="lg" class="space-y-5">
        <div>
            <x-ui.badge variant="default">
                <i data-lucide="file-check-2" class="h-3 w-3"></i>
                <span>Gate Kelulusan Resmi</span>
            </x-ui.badge>
            <h1 class="text-2xl font-bold text-[#0f172a] mt-2">Cek Kelulusan &amp; SKL Digital</h1>
            <p class="text-sm text-[#64748b] mt-1">Masukkan NISN (10 digit), PIN 6-digit dari Tata Usaha, dan Tanggal Lahir Anda.</p>
        </div>

        @if (! empty($throttleMessage))
            <x-ui.alert variant="destructive">
                {{ $throttleMessage }}
            </x-ui.alert>
        @endif

        <form method="POST" action="{{ route('cek-kelulusan.check') }}" class="space-y-4">
            @csrf
            <div>
                <x-ui.label for="nisn">NISN (10 Digit)</x-ui.label>
                <x-ui.input id="nisn" name="nisn" type="text" maxlength="10" value="{{ old('nisn') }}" required />
            </div>
            <div>
                <x-ui.label for="pin">PIN Akses (6 Digit)</x-ui.label>
                <x-ui.input id="pin" name="pin" type="password" maxlength="6" required />
            </div>
            <div>
                <x-ui.label for="birth_date">Tanggal Lahir</x-ui.label>
                <x-ui.input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" required />
            </div>
            <x-ui.button type="submit" variant="primary" size="lg" class="w-full" data-motion-press>
                <i data-lucide="search" class="h-3.5 w-3.5"></i>
                <span>Periksa Status Kelulusan</span>
            </x-ui.button>
        </form>
    </x-ui.card>

    @if ($verifiedRecord)
        <x-ui.card variant="elevated" padding="md" class="border-[#0084f4]/25 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-[#0f172a]">Hasil Verifikasi Kelulusan</h2>
                <x-ui.badge :variant="$verifiedRecord->graduation_status->value === 'passed' ? 'default' : 'destructive'">
                    {{ $verifiedRecord->graduation_status->label() }}
                </x-ui.badge>
            </div>
            <dl class="text-sm space-y-1.5 text-[#0f172a]">
                <div><dt class="inline text-[#64748b]">Nama:</dt> <dd class="inline font-semibold">{{ $verifiedRecord->studentProfile->user->name }}</dd></div>
                <div><dt class="inline text-[#64748b]">Kompetensi Keahlian:</dt> <dd class="inline font-semibold">{{ $verifiedRecord->studentProfile->major->name }}</dd></div>
                <div><dt class="inline text-[#64748b]">Tahun Lulus:</dt> <dd class="inline font-semibold">{{ $verifiedRecord->graduation_year }}</dd></div>
                @if ($verifiedRecord->skl_number)
                    <div><dt class="inline text-[#64748b]">Nomor SKL:</dt> <dd class="inline font-semibold">{{ $verifiedRecord->skl_number }}</dd></div>
                @endif
            </dl>
            @if ($verifiedRecord->graduation_status->value === 'passed')
                <x-ui.button :href="route('skl.download')" variant="default" size="lg" data-motion-press>
                    <i data-lucide="file-check-2" class="h-3.5 w-3.5"></i>
                    <span>Unduh SKL Digital (PDF)</span>
                </x-ui.button>
            @endif
        </x-ui.card>
    @endif
</div>
@endsection

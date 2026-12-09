@extends('layouts.dashboard')

@section('title', 'Brankas Sertifikat')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('portal.partials.nav')
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <x-ui.badge variant="default">Dokumen Kompetensi</x-ui.badge>
        <h1 class="text-2xl font-bold text-[#0f172a] mt-1.5">Brankas Sertifikat &amp; Kredensial</h1>
        <p class="text-xs text-[#64748b] mt-0.5">Simpan sertifikat kompetensi LSP/BNSP atau industri secara privat dan ajukan verifikasi guru produktif.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left: Form Unggah Sertifikat --}}
        <form method="POST" action="{{ route('portal.certificates.store') }}" enctype="multipart/form-data"
            class="lg:col-span-5 bg-white border border-slate-300">
            @csrf
            <div class="px-6 py-4 border-b border-slate-300 bg-[#fafbfc]">
                <h2 class="font-bold text-sm text-[#0f172a]">Unggah Sertifikat Baru</h2>
                <p class="text-[11px] text-[#64748b] mt-0.5">Disimpan aman pada storage privat sekolah.</p>
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <x-ui.label for="cert_title">Judul Sertifikat</x-ui.label>
                    <x-ui.input id="cert_title" type="text" name="title" placeholder="Contoh: Sertifikat Kompetensi Web Developer" required />
                </div>

                <div>
                    <x-ui.label for="cert_issuer">Penerbit (LSP / Industri)</x-ui.label>
                    <x-ui.input id="cert_issuer" type="text" name="issuer_name" placeholder="Contoh: LSP P1 SMKN 1 Purwokerto" required />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-ui.label for="cert_type">Jenis Penerbit</x-ui.label>
                        <x-ui.select id="cert_type" name="issuer_type">
                            @foreach ($issuerTypes as $type)
                                <option value="{{ $type->value }}">{{ $type->label() }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <div>
                        <x-ui.label for="cert_number">Nomor Kredensial</x-ui.label>
                        <x-ui.input id="cert_number" type="text" name="credential_number" placeholder="Opsional" />
                    </div>
                </div>

                <div>
                    <x-ui.label for="cert_date">Tanggal Terbit</x-ui.label>
                    <x-ui.input id="cert_date" type="date" name="issued_at" />
                </div>

                <div>
                    <x-ui.label for="cert_doc">Scan Dokumen (PDF/JPG/PNG, maks. 3MB)</x-ui.label>
                    <input id="cert_doc" type="file" name="document" accept=".pdf,image/jpeg,image/png" required
                        class="w-full border border-slate-300 bg-[#fafbfc] p-1.5 text-xs text-[#64748b] file:mr-3 file:border-0 file:bg-[#0f172a] file:text-white file:px-3.5 file:py-2 file:text-xs file:font-semibold hover:file:bg-[#0084f4] file:cursor-pointer cursor-pointer">
                </div>

                <x-ui.button type="submit" variant="default" size="lg" class="w-full" data-motion-press>
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                    <span>Unggah Sertifikat</span>
                </x-ui.button>
            </div>
        </form>

        {{-- Right: Daftar Sertifikat --}}
        <div class="lg:col-span-7 bg-white border border-slate-300">
            <div class="px-6 py-4 border-b border-slate-300 bg-[#fafbfc] flex items-center justify-between">
                <h2 class="font-bold text-sm text-[#0f172a]">Daftar Sertifikat Tersimpan</h2>
                <span class="text-xs font-semibold text-[#64748b]">{{ $certificates->count() }} dokumen</span>
            </div>

            <div class="divide-y divide-slate-200">
                @forelse ($certificates as $cert)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-[#fafbfc] transition">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-sm text-[#0f172a]">{{ $cert->title }}</h3>
                                <x-ui.badge :variant="$cert->verification_status->value === 'verified' ? 'ink' : 'default'">
                                    {{ $cert->verification_status->label() }}
                                </x-ui.badge>
                                @if ($cert->is_locked)
                                    <x-ui.badge variant="secondary">Terkunci</x-ui.badge>
                                @endif
                            </div>
                            <p class="text-xs text-[#64748b]">
                                {{ $cert->issuer_name }} &middot; {{ $cert->issuer_type->label() }}
                                @if ($cert->credential_number) &middot; No. {{ $cert->credential_number }} @endif
                            </p>
                        </div>

                        <div class="flex items-center gap-2 text-xs shrink-0">
                            @if ($cert->document_path)
                                <x-ui.button :href="route('portal.certificates.download', $cert)" variant="outline" size="sm">
                                    Unduh Scan
                                </x-ui.button>
                            @endif
                            <form method="POST" action="{{ route('portal.certificates.toggle-show', $cert) }}">
                                @csrf
                                <x-ui.button type="submit" variant="outline" size="sm">
                                    {{ $cert->show_on_public_profile ? 'Tampil di Profil' : 'Disembunyikan' }}
                                </x-ui.button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-sm text-[#64748b]">
                        Belum ada sertifikat yang diunggah. Gunakan formulir di samping untuk menambahkan sertifikat kompetensi Anda.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

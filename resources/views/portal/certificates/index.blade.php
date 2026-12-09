@extends('layouts.dashboard')

@section('title', 'Brankas Sertifikat')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('portal.partials.nav')
@endsection

@section('content')
<div class="max-w-5xl space-y-6">
    <div>
        <x-ui.badge variant="accent">Dokumen Kompetensi</x-ui.badge>
        <h1 class="text-2xl font-bold text-foreground mt-1.5">Brankas Sertifikat &amp; Kredensial</h1>
    </div>

    <form method="POST" action="{{ route('portal.certificates.store') }}" enctype="multipart/form-data" class="bg-card rounded-2xl border border-border p-6 space-y-4">
        @csrf
        <h2 class="font-bold text-sm text-foreground">Unggah Sertifikat Baru (Disimpan di Storage Privat)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-ui.label>Judul Sertifikat</x-ui.label>
                <x-ui.input type="text" name="title" required />
            </div>
            <div>
                <x-ui.label>Penerbit (LSP / Industri)</x-ui.label>
                <x-ui.input type="text" name="issuer_name" required />
            </div>
            <div>
                <x-ui.label>Jenis Penerbit</x-ui.label>
                <x-ui.select name="issuer_type">
                    @foreach ($issuerTypes as $type)
                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                    @endforeach
                </x-ui.select>
            </div>
            <div>
                <x-ui.label>Nomor Kredensial</x-ui.label>
                <x-ui.input type="text" name="credential_number" />
            </div>
            <div>
                <x-ui.label>Tanggal Terbit</x-ui.label>
                <x-ui.input type="date" name="issued_at" />
            </div>
            <div>
                <x-ui.label>Scan Dokumen (PDF/JPG/PNG, maks. 3MB)</x-ui.label>
                <input type="file" name="document" accept=".pdf,image/jpeg,image/png" required class="w-full text-xs text-muted-foreground pt-2">
            </div>
        </div>
        <x-ui.button type="submit" variant="primary" size="lg" data-motion-press>
            Unggah Sertifikat
        </x-ui.button>
    </form>

    <div class="space-y-3">
        @foreach ($certificates as $cert)
            <x-ui.card variant="default" padding="md" class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-bold text-foreground">{{ $cert->title }}</h3>
                        <x-ui.badge :variant="$cert->verification_status->value === 'verified' ? 'ink' : 'accent'">
                            {{ $cert->verification_status->label() }}
                        </x-ui.badge>
                        @if ($cert->is_locked)
                            <x-ui.badge variant="secondary">Terkunci</x-ui.badge>
                        @endif
                    </div>
                    <p class="text-xs text-muted-foreground mt-1">{{ $cert->issuer_name }} &middot; {{ $cert->issuer_type->label() }}</p>
                </div>
                <div class="flex items-center gap-2 text-xs">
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
            </x-ui.card>
        @endforeach
    </div>
</div>
@endsection

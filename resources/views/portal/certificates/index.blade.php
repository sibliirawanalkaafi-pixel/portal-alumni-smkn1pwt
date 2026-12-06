@extends('layouts.app')

@section('title', 'Brankas Sertifikat')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <h1 class="text-2xl font-bold text-slate-900">Brankas Sertifikat &amp; Kredensial</h1>

    <form method="POST" action="{{ route('portal.certificates.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        @csrf
        <h2 class="font-bold text-slate-900">Unggah Sertifikat Baru (Disimpan di Storage Privat)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Sertifikat</label>
                <input type="text" name="title" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Penerbit (LSP / Industri)</label>
                <input type="text" name="issuer_name" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Penerbit</label>
                <select name="issuer_type" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach ($issuerTypes as $type)
                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Kredensial</label>
                <input type="text" name="credential_number" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Terbit</label>
                <input type="date" name="issued_at" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Scan Dokumen (PDF/JPG/PNG, maks. 3MB)</label>
                <input type="file" name="document" accept=".pdf,image/jpeg,image/png" required class="w-full text-sm text-slate-600">
            </div>
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">Unggah Sertifikat</button>
    </form>

    <div class="space-y-3">
        @foreach ($certificates as $cert)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-slate-900">{{ $cert->title }}</h3>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $cert->verification_status->label() }}</span>
                        @if ($cert->is_locked)
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Terkunci</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">{{ $cert->issuer_name }} &bull; {{ $cert->issuer_type->label() }}</p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    @if ($cert->document_path)
                        <a href="{{ route('portal.certificates.download', $cert) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 font-semibold text-slate-800">Unduh Scan</a>
                    @endif
                    <form method="POST" action="{{ route('portal.certificates.toggle-show', $cert) }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 font-semibold cursor-pointer">
                            {{ $cert->show_on_public_profile ? 'Tampil di Profil' : 'Disembunyikan' }}
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Pengaturan Website Sekolah — Admin TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <x-ui.badge variant="default">Konfigurasi Dinamis</x-ui.badge>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a] mt-1.5">Edit Identitas &amp; Konten Website</h1>
        <p class="text-sm text-[#64748b] mt-1">Perubahan di halaman ini langsung memperbarui nama sekolah, kontak resmi, kepala sekolah pada SKL PDF, dan teks footer publik.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="border border-slate-300 bg-white p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <x-ui.label for="school_name">Nama Resmi Sekolah</x-ui.label>
                <x-ui.input id="school_name" name="school_name" type="text" value="{{ old('school_name', $settings['school_name']) }}" required />
            </div>
            <div class="space-y-1.5">
                <x-ui.label for="school_npsn">NPSN</x-ui.label>
                <x-ui.input id="school_npsn" name="school_npsn" type="text" value="{{ old('school_npsn', $settings['school_npsn']) }}" required />
            </div>
            <div class="sm:col-span-2 space-y-1.5">
                <x-ui.label for="school_tagline">Tagline / Bidang Keahlian (Tampil di Kop SKL PDF)</x-ui.label>
                <x-ui.input id="school_tagline" name="school_tagline" type="text" value="{{ old('school_tagline', $settings['school_tagline']) }}" required />
            </div>
            <div class="sm:col-span-2 space-y-1.5">
                <x-ui.label for="hero_description">Deskripsi Singkat Portal (Tampil di Footer &amp; Beranda)</x-ui.label>
                <x-ui.textarea id="hero_description" name="hero_description" rows="2" required>{{ old('hero_description', $settings['hero_description']) }}</x-ui.textarea>
            </div>
            <div class="sm:col-span-2 space-y-1.5">
                <x-ui.label for="school_address">Alamat Lengkap Sekolah</x-ui.label>
                <x-ui.input id="school_address" name="school_address" type="text" value="{{ old('school_address', $settings['school_address']) }}" required />
            </div>
            <div class="space-y-1.5">
                <x-ui.label for="school_email">Email Resmi Sekolah</x-ui.label>
                <x-ui.input id="school_email" name="school_email" type="email" value="{{ old('school_email', $settings['school_email']) }}" required />
            </div>
            <div class="space-y-1.5">
                <x-ui.label for="school_phone">Nomor Telepon</x-ui.label>
                <x-ui.input id="school_phone" name="school_phone" type="text" value="{{ old('school_phone', $settings['school_phone']) }}" required />
            </div>
            <div class="space-y-1.5">
                <x-ui.label for="service_hours">Jam Layanan Tata Usaha</x-ui.label>
                <x-ui.input id="service_hours" name="service_hours" type="text" value="{{ old('service_hours', $settings['service_hours']) }}" required />
            </div>
            <div class="space-y-1.5">
                <x-ui.label for="principal_name">Nama Kepala Sekolah (Untuk TTD SKL PDF)</x-ui.label>
                <x-ui.input id="principal_name" name="principal_name" type="text" value="{{ old('principal_name', $settings['principal_name']) }}" required />
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 flex justify-end">
            <button type="submit" data-motion-press class="bg-[#0f172a] hover:bg-[#0084f4] text-white px-6 py-2.5 text-xs font-semibold transition cursor-pointer">
                Simpan Pengaturan Website
            </button>
        </div>
    </form>
</div>
@endsection

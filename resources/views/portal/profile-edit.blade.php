@extends('layouts.dashboard')

@section('title', 'Edit Profil & Privasi UU PDP')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('portal.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('portal.dashboard')" variant="outline" size="md">
        Kembali ke Portal
    </x-ui.button>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <x-ui.badge variant="default">Pengaturan Akun &amp; UU PDP</x-ui.badge>
        <h1 class="text-2xl font-bold text-[#0f172a] mt-1.5">Edit Profil &amp; Privasi</h1>
        <p class="text-xs text-[#64748b] mt-0.5">Perbarui profil publik, riwayat karir, keahlian, dan persetujuan visibilitas sesuai UU PDP.</p>
    </div>

    <form method="POST" action="{{ route('portal.profile.update') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @method('PUT')

        {{-- Left Column: Identitas, Bio, Karir & Skill --}}
        <div class="lg:col-span-8 bg-white border border-slate-300">
            <div class="px-6 py-4 border-b border-slate-300 bg-[#fafbfc]">
                <h2 class="text-sm font-bold text-[#0f172a]">Informasi Profil &amp; Portofolio</h2>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <x-ui.label>Headline Profesional</x-ui.label>
                        <x-ui.input type="text" name="headline" value="{{ old('headline', $profile->headline) }}" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-ui.label>Bio Narasi (Minimal 100 kata untuk SEO Publik)</x-ui.label>
                        <x-ui.textarea name="bio_narrative" rows="6">{{ old('bio_narrative', $profile->bio_narrative) }}</x-ui.textarea>
                    </div>

                    <div>
                        <x-ui.label>Status Karir Saat Ini</x-ui.label>
                        <x-ui.select name="career_status">
                            @foreach ($careerStatuses as $status)
                                <option value="{{ $status->value }}" @selected(old('career_status', $profile->career_status->value) === $status->value)>{{ $status->label() }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div>
                        <x-ui.label>Perusahaan / Kampus Saat Ini</x-ui.label>
                        <x-ui.input type="text" name="current_company_or_campus" value="{{ old('current_company_or_campus', $profile->current_company_or_campus) }}" />
                    </div>

                    <div>
                        <x-ui.label>Jabatan / Program Studi</x-ui.label>
                        <x-ui.input type="text" name="current_role_or_major" value="{{ old('current_role_or_major', $profile->current_role_or_major) }}" />
                    </div>

                    <div>
                        <x-ui.label>Foto Profil (WebP/JPG/PNG, maks. 3MB)</x-ui.label>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp"
                            class="w-full border border-slate-300 bg-[#fafbfc] p-1.5 text-xs text-[#64748b] file:mr-3 file:border-0 file:bg-[#0f172a] file:text-white file:px-3.5 file:py-2 file:text-xs file:font-semibold hover:file:bg-[#0084f4] file:cursor-pointer cursor-pointer">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-slate-200 pt-5">
                    <div>
                        <x-ui.label>URL GitHub</x-ui.label>
                        <x-ui.input type="url" name="github_url" value="{{ old('github_url', $profile->external_links['github'] ?? '') }}" placeholder="https://github.com/..." />
                    </div>
                    <div>
                        <x-ui.label>URL LinkedIn</x-ui.label>
                        <x-ui.input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->external_links['linkedin'] ?? '') }}" placeholder="https://linkedin.com/in/..." />
                    </div>
                    <div>
                        <x-ui.label>URL Portofolio / Web</x-ui.label>
                        <x-ui.input type="url" name="website_url" value="{{ old('website_url', $profile->external_links['website'] ?? '') }}" placeholder="https://..." />
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-5">
                    <x-ui.label class="mb-2">Keahlian / Skill Tag</x-ui.label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        @php $selectedSkills = old('skills', $profile->skills->pluck('id')->all()); @endphp
                        @foreach ($allSkills as $skill)
                            <label class="inline-flex items-center gap-2 text-xs text-[#0f172a] border border-slate-300 bg-[#fafbfc] px-3 py-2 cursor-pointer hover:border-[#0084f4] transition">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $selectedSkills)) class="rounded-none border-slate-300 text-[#0084f4]">
                                <span class="truncate">{{ $skill->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Kontrol Privasi & Simpan --}}
        <div class="lg:col-span-4 bg-white border border-slate-300">
            <div class="px-6 py-4 border-b border-slate-300 bg-[#fafbfc]">
                <h2 class="text-sm font-bold text-[#0f172a]">Kontrol Privasi &amp; UU PDP</h2>
            </div>

            <div class="p-6 space-y-5">
                <div>
                    <x-ui.label>Visibilitas Profil</x-ui.label>
                    <x-ui.select name="visibility">
                        @foreach ($visibilities as $visibility)
                            <option value="{{ $visibility->value }}" @selected(old('visibility', $profile->visibility->value) === $visibility->value)>{{ $visibility->label() }}</option>
                        @endforeach
                    </x-ui.select>
                </div>

                <label class="flex items-start gap-2.5 text-xs text-[#475569] leading-relaxed border border-slate-200 bg-[#fafbfc] p-3.5 cursor-pointer">
                    <input type="hidden" name="consent_by_guardian" value="0">
                    <input type="checkbox" name="consent_by_guardian" value="1" @checked(old('consent_by_guardian', $profile->consent_by_guardian)) class="mt-0.5 rounded-none border-slate-300 text-[#0084f4]">
                    <span>Saya menyatakan profil dan karya publik ini telah mendapat persetujuan orang tua/wali (UU PDP) untuk ditampilkan di direktori sekolah dan mesin pencari.</span>
                </label>

                <x-ui.button type="submit" variant="default" size="lg" class="w-full" data-motion-press>
                    Simpan Perubahan
                </x-ui.button>
            </div>
        </div>
    </form>
</div>
@endsection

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
<div class="max-w-4xl space-y-6">
    <div>
        <x-ui.badge variant="accent">Pengaturan Akun &amp; UU PDP</x-ui.badge>
        <h1 class="text-2xl font-bold text-foreground mt-1.5">Edit Profil &amp; Privasi</h1>
    </div>

    <form method="POST" action="{{ route('portal.profile.update') }}" enctype="multipart/form-data" class="bg-card rounded-2xl border border-border p-6 space-y-6">
        @csrf
        @method('PUT')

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
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-muted-foreground pt-2">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-border pt-5">
            <div>
                <x-ui.label>URL GitHub</x-ui.label>
                <x-ui.input type="url" name="github_url" value="{{ old('github_url', $profile->external_links['github'] ?? '') }}" />
            </div>
            <div>
                <x-ui.label>URL LinkedIn</x-ui.label>
                <x-ui.input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->external_links['linkedin'] ?? '') }}" />
            </div>
            <div>
                <x-ui.label>URL Portofolio / Web</x-ui.label>
                <x-ui.input type="url" name="website_url" value="{{ old('website_url', $profile->external_links['website'] ?? '') }}" />
            </div>
        </div>

        <div class="border-t border-border pt-5">
            <x-ui.label class="mb-2">Keahlian / Skill Tag</x-ui.label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @php $selectedSkills = old('skills', $profile->skills->pluck('id')->all()); @endphp
                @foreach ($allSkills as $skill)
                    <label class="inline-flex items-center gap-2 text-xs text-foreground rounded-xl bg-secondary px-3 py-2">
                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $selectedSkills)) class="rounded border-border text-primary">
                        <span>{{ $skill->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <x-ui.card variant="ice" padding="md" class="space-y-4">
            <h2 class="text-sm font-bold text-foreground">Kontrol Privasi &amp; Persetujuan UU PDP</h2>
            <div>
                <x-ui.label>Visibilitas Profil</x-ui.label>
                <x-ui.select name="visibility" class="bg-card">
                    @foreach ($visibilities as $visibility)
                        <option value="{{ $visibility->value }}" @selected(old('visibility', $profile->visibility->value) === $visibility->value)>{{ $visibility->label() }}</option>
                    @endforeach
                </x-ui.select>
            </div>
            <label class="flex items-start gap-2.5 text-xs text-foreground leading-relaxed">
                <input type="hidden" name="consent_by_guardian" value="0">
                <input type="checkbox" name="consent_by_guardian" value="1" @checked(old('consent_by_guardian', $profile->consent_by_guardian)) class="mt-0.5 rounded border-border text-primary">
                <span>Saya menyatakan profil dan karya publik ini telah mendapat persetujuan orang tua/wali (UU PDP) untuk ditampilkan di direktori sekolah dan mesin pencari.</span>
            </label>
        </x-ui.card>

        <div class="flex justify-end">
            <x-ui.button type="submit" variant="primary" size="lg" data-motion-press>
                Simpan Perubahan
            </x-ui.button>
        </div>
    </form>
</div>
@endsection

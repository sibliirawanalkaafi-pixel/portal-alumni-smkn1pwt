@extends('layouts.app')

@section('title', 'Edit Profil & Privasi UU PDP')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Edit Profil &amp; Privasi</h1>
        <a href="{{ route('portal.dashboard') }}" class="text-sm font-medium text-indigo-600 hover:underline">&larr; Kembali ke Portal</a>
    </div>

    <form method="POST" action="{{ route('portal.profile.update') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Headline Profesional</label>
                <input type="text" name="headline" value="{{ old('headline', $profile->headline) }}"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Bio Narasi (Minimal 100 kata untuk SEO Publik)</label>
                <textarea name="bio_narrative" rows="6" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('bio_narrative', $profile->bio_narrative) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status Karir Saat Ini</label>
                <select name="career_status" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach ($careerStatuses as $status)
                        <option value="{{ $status->value }}" @selected(old('career_status', $profile->career_status->value) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Perusahaan / Kampus Saat Ini</label>
                <input type="text" name="current_company_or_campus" value="{{ old('current_company_or_campus', $profile->current_company_or_campus) }}"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan / Program Studi</label>
                <input type="text" name="current_role_or_major" value="{{ old('current_role_or_major', $profile->current_role_or_major) }}"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Foto Profil (WebP/JPG/PNG, maks. 3MB)</label>
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-slate-600">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-slate-200 pt-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">URL GitHub</label>
                <input type="url" name="github_url" value="{{ old('github_url', $profile->external_links['github'] ?? '') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">URL LinkedIn</label>
                <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->external_links['linkedin'] ?? '') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">URL Portofolio / Web</label>
                <input type="url" name="website_url" value="{{ old('website_url', $profile->external_links['website'] ?? '') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="border-t border-slate-200 pt-5">
            <label class="block text-sm font-medium text-slate-700 mb-2">Keahlian / Skill Tag</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @php $selectedSkills = old('skills', $profile->skills->pluck('id')->all()); @endphp
                @foreach ($allSkills as $skill)
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $selectedSkills)) class="rounded border-slate-300 text-indigo-600">
                        <span>{{ $skill->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="border-t border-slate-200 pt-5 space-y-4 bg-slate-50 rounded-xl p-4">
            <h2 class="text-sm font-bold text-slate-900">Kontrol Privasi &amp; Persetujuan UU PDP</h2>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Visibilitas Profil</label>
                <select name="visibility" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm">
                    @foreach ($visibilities as $visibility)
                        <option value="{{ $visibility->value }}" @selected(old('visibility', $profile->visibility->value) === $visibility->value)>{{ $visibility->label() }}</option>
                    @endforeach
                </select>
            </div>
            <label class="flex items-start gap-2.5 text-sm text-slate-700">
                <input type="hidden" name="consent_by_guardian" value="0">
                <input type="checkbox" name="consent_by_guardian" value="1" @checked(old('consent_by_guardian', $profile->consent_by_guardian)) class="mt-0.5 rounded border-slate-300 text-indigo-600">
                <span>Saya menyatakan profil dan karya publik ini telah mendapat persetujuan orang tua/wali (UU PDP) untuk ditampilkan di direktori sekolah dan mesin pencari.</span>
            </label>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

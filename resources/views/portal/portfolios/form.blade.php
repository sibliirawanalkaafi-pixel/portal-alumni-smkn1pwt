@extends('layouts.app')

@section('title', $item->exists ? 'Edit Karya' : 'Tambah Karya Baru')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">{{ $item->exists ? 'Edit Karya Logbook' : 'Tambah Karya Baru' }}</h1>

    <form method="POST" action="{{ $item->exists ? route('portal.portfolios.update', $item) : route('portal.portfolios.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Karya</label>
                <input type="text" name="title" value="{{ old('title', $item->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                <select name="category" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category', $item->category?->value) === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Periode / Tahun</label>
                <input type="text" name="period_label" value="{{ old('period_label', $item->period_label) }}" placeholder="Contoh: PKL Semester Genap 2026" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Instansi / Mitra PKL</label>
                <input type="text" name="organization_name" value="{{ old('organization_name', $item->organization_name) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Foto Cover (Otomatis WebP, maks. 3MB)</label>
                <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-slate-600">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Latar Belakang Masalah (Problem Statement)</label>
            <textarea name="problem_statement" rows="3" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('problem_statement', $item->problem_statement) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Proses Pengerjaan &amp; Peran (Process &amp; Role)</label>
            <textarea name="process_and_role" rows="3" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('process_and_role', $item->process_and_role) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Hasil &amp; Dampak (Outcome Summary)</label>
            <textarea name="outcome_summary" rows="3" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('outcome_summary', $item->outcome_summary) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">URL Demo</label>
                <input type="url" name="demo_url" value="{{ old('demo_url', $item->demo_url) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">URL Repository</label>
                <input type="url" name="repo_url" value="{{ old('repo_url', $item->repo_url) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Keahlian Terkait</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @php $selectedSkills = old('skills', $item->exists ? $item->skills->pluck('id')->all() : []); @endphp
                @foreach ($skills as $skill)
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $selectedSkills)) class="rounded border-slate-300 text-indigo-600">
                        <span>{{ $skill->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-slate-200">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="submit_now" value="1" class="rounded border-slate-300 text-indigo-600">
                <span>Langsung ajukan ke Guru Produktif (untuk siswa aktif)</span>
            </label>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                Simpan Karya
            </button>
        </div>
    </form>
</div>
@endsection

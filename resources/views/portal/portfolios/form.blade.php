@extends('layouts.dashboard')

@section('title', $item->exists ? 'Edit Karya' : 'Tambah Karya Baru')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('portal.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('portal.portfolios.index')" variant="outline" size="md">
        Kembali ke Logbook
    </x-ui.button>
@endsection

@section('content')
<div class="max-w-4xl space-y-6">
    <h1 class="text-2xl font-bold text-foreground">{{ $item->exists ? 'Edit Karya Logbook' : 'Tambah Karya Baru' }}</h1>

    <form method="POST" action="{{ $item->exists ? route('portal.portfolios.update', $item) : route('portal.portfolios.store') }}" enctype="multipart/form-data" class="bg-card rounded-2xl border border-border p-6 space-y-5">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <x-ui.label>Judul Karya</x-ui.label>
                <x-ui.input type="text" name="title" value="{{ old('title', $item->title) }}" required />
            </div>
            <div>
                <x-ui.label>Kategori</x-ui.label>
                <x-ui.select name="category">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category', $item->category?->value) === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </x-ui.select>
            </div>
            <div>
                <x-ui.label>Periode / Tahun</x-ui.label>
                <x-ui.input type="text" name="period_label" value="{{ old('period_label', $item->period_label) }}" placeholder="Contoh: PKL Semester Genap 2026" />
            </div>
            <div>
                <x-ui.label>Instansi / Mitra PKL</x-ui.label>
                <x-ui.input type="text" name="organization_name" value="{{ old('organization_name', $item->organization_name) }}" />
            </div>
            <div>
                <x-ui.label>Foto Cover (Otomatis WebP, maks. 3MB)</x-ui.label>
                <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-muted-foreground pt-2">
            </div>
        </div>

        <div>
            <x-ui.label>Latar Belakang Masalah (Problem Statement)</x-ui.label>
            <x-ui.textarea name="problem_statement" rows="3" required>{{ old('problem_statement', $item->problem_statement) }}</x-ui.textarea>
        </div>

        <div>
            <x-ui.label>Proses Pengerjaan &amp; Peran (Process &amp; Role)</x-ui.label>
            <x-ui.textarea name="process_and_role" rows="3" required>{{ old('process_and_role', $item->process_and_role) }}</x-ui.textarea>
        </div>

        <div>
            <x-ui.label>Hasil &amp; Dampak (Outcome Summary)</x-ui.label>
            <x-ui.textarea name="outcome_summary" rows="3" required>{{ old('outcome_summary', $item->outcome_summary) }}</x-ui.textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-ui.label>URL Demo</x-ui.label>
                <x-ui.input type="url" name="demo_url" value="{{ old('demo_url', $item->demo_url) }}" />
            </div>
            <div>
                <x-ui.label>URL Repository</x-ui.label>
                <x-ui.input type="url" name="repo_url" value="{{ old('repo_url', $item->repo_url) }}" />
            </div>
        </div>

        <div>
            <x-ui.label class="mb-2">Keahlian Terkait</x-ui.label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @php $selectedSkills = old('skills', $item->exists ? $item->skills->pluck('id')->all() : []); @endphp
                @foreach ($skills as $skill)
                    <label class="inline-flex items-center gap-2 text-xs text-foreground rounded-xl bg-secondary px-3 py-2">
                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $selectedSkills)) class="rounded border-border text-primary">
                        <span>{{ $skill->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-border">
            <label class="inline-flex items-center gap-2 text-xs text-foreground">
                <input type="checkbox" name="submit_now" value="1" class="rounded border-border text-primary">
                <span>Langsung ajukan ke Guru Produktif (untuk siswa aktif)</span>
            </label>
            <x-ui.button type="submit" variant="primary" size="lg" data-motion-press>
                Simpan Karya
            </x-ui.button>
        </div>
    </form>
</div>
@endsection

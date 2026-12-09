@extends('layouts.dashboard')

@section('title', ($announcement ? 'Edit Pengumuman' : 'Tambah Pengumuman').' â€” Admin TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('admin.announcements.index')" variant="outline" size="md">
        Kembali ke daftar
    </x-ui.button>
@endsection

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <x-ui.badge variant="accent">Pengumuman Sekolah</x-ui.badge>
        <h1 class="text-2xl font-bold text-foreground mt-1.5">
            {{ $announcement ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' }}
        </h1>
    </div>

    <form method="POST"
        action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
        class="bg-white rounded-none border border-slate-300 p-6 space-y-5">
        @csrf
        @if ($announcement) @method('PUT') @endif

        <div>
            <x-ui.label for="title">Judul Pengumuman</x-ui.label>
            <x-ui.input id="title" type="text" name="title" maxlength="180" value="{{ old('title', $announcement?->title) }}" required />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-ui.label for="category">Kategori</x-ui.label>
                <x-ui.select id="category" name="category" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->value }}" @selected(old('category', $announcement?->category?->value) === $category->value)>
                            {{ $category->label() }}
                        </option>
                    @endforeach
                </x-ui.select>
            </div>

            <div>
                <x-ui.label for="published_at">Waktu Publikasi (Kosongkan untuk Draft)</x-ui.label>
                <x-ui.input id="published_at" type="datetime-local" name="published_at"
                    value="{{ old('published_at', $announcement?->published_at?->format('Y-m-d\TH:i')) }}" />
            </div>
        </div>

        <div>
            <x-ui.label for="summary">Ringkasan Singkat (Maks. 320 karakter)</x-ui.label>
            <x-ui.input id="summary" type="text" name="summary" maxlength="320" value="{{ old('summary', $announcement?->summary) }}" required />
        </div>

        <div>
            <x-ui.label for="body">Isi Pengumuman</x-ui.label>
            <x-ui.textarea id="body" name="body" rows="8" required>{{ old('body', $announcement?->body) }}</x-ui.textarea>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-3 border-t border-slate-300">
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-foreground">
                <input type="hidden" name="is_pinned" value="0">
                <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $announcement?->is_pinned)) class="rounded border-slate-300 text-primary">
                <span>Sematkan sebagai pengumuman penting (Pinned)</span>
            </label>

            <x-ui.button type="submit" variant="primary" size="lg" data-motion-press>
                Simpan Pengumuman
            </x-ui.button>
        </div>
    </form>
</div>
@endsection

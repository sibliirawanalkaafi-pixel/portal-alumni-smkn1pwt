@extends('layouts.dashboard')

@section('title', 'Master Jurusan — Admin TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <x-ui.badge variant="accent">Master Akademik</x-ui.badge>
        <h1 class="text-2xl font-bold text-foreground mt-1.5">Program Keahlian / Jurusan</h1>
        <p class="text-xs text-muted-foreground mt-0.5">Tambah atau perbarui kompetensi keahlian yang tampil di direktori sekolah dan hub SEO jurusan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <form method="POST" action="{{ route('admin.majors.store') }}" class="lg:col-span-4 bg-white rounded-none border border-slate-300 p-6 space-y-4">
            @csrf
            <h2 class="text-base font-bold text-foreground">Tambah Jurusan Baru</h2>
            <div>
                <x-ui.label for="new_code">Kode Jurusan</x-ui.label>
                <x-ui.input id="new_code" type="text" name="code" maxlength="20" value="{{ old('code') }}" placeholder="Contoh: TJKT" required />
            </div>
            <div>
                <x-ui.label for="new_name">Nama Kompetensi Keahlian</x-ui.label>
                <x-ui.input id="new_name" type="text" name="name" maxlength="120" value="{{ old('name') }}" required />
            </div>
            <div>
                <x-ui.label for="new_desc">Deskripsi Singkat</x-ui.label>
                <x-ui.textarea id="new_desc" name="description" rows="2">{{ old('description') }}</x-ui.textarea>
            </div>
            <div>
                <x-ui.label for="new_comp">Ringkasan Kompetensi</x-ui.label>
                <x-ui.textarea id="new_comp" name="competency_summary" rows="2">{{ old('competency_summary') }}</x-ui.textarea>
            </div>
            <x-ui.button type="submit" variant="primary" size="lg" class="w-full" data-motion-press>
                <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                <span>Tambah Jurusan</span>
            </x-ui.button>
        </form>

        <div class="lg:col-span-8 space-y-4">
            @foreach ($majors as $major)
                <form method="POST" action="{{ route('admin.majors.update', $major) }}" class="bg-white rounded-none border border-slate-300 p-5 space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
                        <div class="flex items-center gap-2">
                            <x-ui.badge variant="accent" class="font-bold">{{ $major->code }}</x-ui.badge>
                            <span class="text-sm font-bold text-foreground">{{ $major->name }}</span>
                        </div>
                        <span class="text-xs text-muted-foreground">{{ $major->student_profiles_count }} siswa/alumni &middot; {{ $major->teachers_count }} guru</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                        <div>
                            <x-ui.label>Kode</x-ui.label>
                            <x-ui.input type="text" name="code" value="{{ $major->code }}" required />
                        </div>
                        <div class="sm:col-span-3">
                            <x-ui.label>Nama Jurusan</x-ui.label>
                            <x-ui.input type="text" name="name" value="{{ $major->name }}" required />
                        </div>
                        <div class="sm:col-span-2">
                            <x-ui.label>Deskripsi</x-ui.label>
                            <x-ui.textarea name="description" rows="2">{{ $major->description }}</x-ui.textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <x-ui.label>Kompetensi Inti</x-ui.label>
                            <x-ui.textarea name="competency_summary" rows="2">{{ $major->competency_summary }}</x-ui.textarea>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <x-ui.button type="submit" variant="outline" size="md" data-motion-press>
                            Perbarui {{ $major->code }}
                        </x-ui.button>
                    </div>
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection

@extends('layouts.dashboard')

@section('title', $item->exists ? 'Edit Karya — Editor' : 'Tambah Karya Baru — Editor')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('portal.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('portal.portfolios.index')" variant="outline" size="md">
        &larr; Kembali ke Logbook
    </x-ui.button>
@endsection

@section('content')
@php
    $initialProblem = old('problem_statement', (string) $item->problem_statement);
    $initialProcess = old('process_and_role', (string) $item->process_and_role);
    $initialOutcome = old('outcome_summary', (string) $item->outcome_summary);
    $initialPreview = $item->exists ? $item->coverImageUrl() : null;
    $selectedSkills = old('skills', $item->exists ? $item->skills->pluck('id')->all() : []);
@endphp

<form
    method="POST"
    action="{{ $item->exists ? route('portal.portfolios.update', $item) : route('portal.portfolios.store') }}"
    enctype="multipart/form-data"
    x-data="{
        problem: @js($initialProblem),
        process: @js($initialProcess),
        outcome: @js($initialOutcome),
        previewUrl: @js($initialPreview),
        submitNow: 0,
        countWords(text) {
            const trimmed = (text || '').trim();
            return trimmed ? trimmed.split(/\s+/).length : 0;
        },
        get totalWords() {
            return this.countWords(this.problem) + this.countWords(this.process) + this.countWords(this.outcome);
        },
        get seoProgress() {
            return Math.min(100, Math.round((this.totalWords / 120) * 100));
        },
        onFileChange(event) {
            const file = event.target.files?.[0];
            if (file) {
                this.previewUrl = URL.createObjectURL(file);
            }
        }
    }"
    class="space-y-0 border border-slate-300 bg-white"
>
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <input type="hidden" name="submit_now" :value="submitNow">

    {{-- WordPress-style Top Editor Bar --}}
    <div class="px-5 sm:px-6 py-3.5 border-b border-slate-300 bg-[#fafbfc] flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <span class="px-2.5 py-1 border border-slate-300 bg-white text-[11px] font-bold uppercase tracking-wider text-[#0084f4]">
                Editor Karya
            </span>
            <span class="text-xs text-[#64748b]">
                Status:
                <strong class="text-[#0f172a]">{{ $item->exists ? $item->approval_status->label() : 'Draft Baru' }}</strong>
            </span>
            <span class="text-xs px-2.5 py-1 border"
                :class="totalWords >= 120 ? 'border-[#16a34a]/40 bg-[#16a34a]/10 text-[#16a34a] font-semibold' : 'border-slate-300 bg-white text-[#64748b]'">
                <span x-text="totalWords"></span> / 120 kata SEO
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" @click="submitNow = 0"
                class="border border-slate-300 bg-white hover:bg-[#f2f6fb] text-[#0f172a] px-4 py-2 text-xs font-semibold transition cursor-pointer">
                Simpan Draft
            </button>
            <button type="submit" @click="submitNow = 1" data-motion-press
                class="bg-[#0084f4] hover:bg-[#0267c1] text-white px-5 py-2 text-xs font-semibold transition cursor-pointer">
                Simpan &amp; Ajukan Review
            </button>
        </div>
    </div>

    {{-- WordPress 2-Column Workspace: Left Main Canvas + Right Inspector --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
        {{-- Left Main Block Editor --}}
        <div class="lg:col-span-8 p-6 sm:p-10 space-y-8 bg-white">
            {{-- Post Title Block --}}
            <div class="space-y-1.5 pb-4 border-b border-slate-200">
                <label for="title" class="text-[11px] font-bold uppercase tracking-wider text-[#64748b]">Judul Karya</label>
                <input id="title" type="text" name="title" value="{{ old('title', $item->title) }}" required
                    placeholder="Tambahkan judul karya atau proyek Anda..."
                    class="w-full border-0 p-0 text-2xl sm:text-3xl font-bold text-[#0f172a] placeholder:text-slate-300 focus:outline-none focus:ring-0">
            </div>

            {{-- Block 1: Problem Statement --}}
            <div class="border border-slate-300 bg-white">
                <div class="px-4 py-2.5 border-b border-slate-200 bg-[#fafbfc] flex items-center justify-between text-xs">
                    <span class="font-bold text-[#0f172a]">Blok 01 &mdash; Latar Belakang Masalah</span>
                    <span class="text-[#64748b]"><span x-text="countWords(problem)"></span> kata</span>
                </div>
                <textarea name="problem_statement" x-model="problem" rows="5" required
                    placeholder="Jelaskan masalah nyata yang melatarbelakangi proyek, praktik PKL, atau tugas UKK ini..."
                    class="w-full border-0 p-4 text-sm text-[#0f172a] placeholder:text-[#94a3b8] leading-relaxed focus:outline-none focus:ring-0 resize-y"></textarea>
            </div>

            {{-- Block 2: Process & Role --}}
            <div class="border border-slate-300 bg-white">
                <div class="px-4 py-2.5 border-b border-slate-200 bg-[#fafbfc] flex items-center justify-between text-xs">
                    <span class="font-bold text-[#0f172a]">Blok 02 &mdash; Proses Pengerjaan &amp; Peran Anda</span>
                    <span class="text-[#64748b]"><span x-text="countWords(process)"></span> kata</span>
                </div>
                <textarea name="process_and_role" x-model="process" rows="5" required
                    placeholder="Uraikan langkah teknis, alat/teknologi yang dipakai, dan peran spesifik Anda..."
                    class="w-full border-0 p-4 text-sm text-[#0f172a] placeholder:text-[#94a3b8] leading-relaxed focus:outline-none focus:ring-0 resize-y"></textarea>
            </div>

            {{-- Block 3: Outcome Summary --}}
            <div class="border border-slate-300 bg-white">
                <div class="px-4 py-2.5 border-b border-slate-200 bg-[#fafbfc] flex items-center justify-between text-xs">
                    <span class="font-bold text-[#0f172a]">Blok 03 &mdash; Hasil, Dampak &amp; Evaluasi</span>
                    <span class="text-[#64748b]"><span x-text="countWords(outcome)"></span> kata</span>
                </div>
                <textarea name="outcome_summary" x-model="outcome" rows="5" required
                    placeholder="Ceritakan hasil terukur, peningkatan efisiensi, atau manfaat nyata yang dicapai..."
                    class="w-full border-0 p-4 text-sm text-[#0f172a] placeholder:text-[#94a3b8] leading-relaxed focus:outline-none focus:ring-0 resize-y"></textarea>
            </div>

            {{-- Block 4: External Links --}}
            <div class="border border-slate-300 bg-[#fafbfc] p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <x-ui.label>URL Demo / Pratinjau Langsung</x-ui.label>
                    <x-ui.input type="url" name="demo_url" value="{{ old('demo_url', $item->demo_url) }}" placeholder="https://..." class="bg-white!" />
                </div>
                <div class="space-y-1.5">
                    <x-ui.label>URL Repository / Dokumentasi</x-ui.label>
                    <x-ui.input type="url" name="repo_url" value="{{ old('repo_url', $item->repo_url) }}" placeholder="https://github.com/..." class="bg-white!" />
                </div>
            </div>
        </div>

        {{-- Right WordPress Document Inspector Sidebar --}}
        <aside class="lg:col-span-4 bg-[#fafbfc] divide-y divide-slate-300">
            {{-- Panel 1: Kelengkapan SEO --}}
            <div class="p-5 space-y-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold uppercase tracking-wider text-[#0f172a]">Kelengkapan Narasi</span>
                    <span class="font-bold text-[#0084f4]" x-text="seoProgress + '%'"></span>
                </div>
                <div class="w-full h-2 bg-slate-200 overflow-hidden">
                    <div class="h-full transition-all duration-300" :class="totalWords >= 120 ? 'bg-[#16a34a]' : 'bg-[#0084f4]'" :style="'width: ' + seoProgress + '%'"></div>
                </div>
                <p class="text-[11px] text-[#64748b] leading-relaxed">
                    Minimal <strong>120 kata</strong> gabungan dari tiga blok narasi agar karya memenuhi syarat indeksasi SEO publik sekolah.
                </p>
            </div>

            {{-- Panel 2: Gambar Unggulan (Featured Image) --}}
            <div class="p-5 space-y-3" x-data="{ open: true }">
                <button type="button" @click="open = !open" class="w-full flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#0f172a] cursor-pointer">
                    <span>Gambar Unggulan</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-[#64748b] transition-transform" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" class="space-y-3">
                    <template x-if="previewUrl">
                        <div class="border border-slate-300 bg-white">
                            <img :src="previewUrl" alt="Pratinjau Gambar Unggulan" class="w-full h-44 object-cover">
                        </div>
                    </template>
                    <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp" @change="onFileChange($event)"
                        class="w-full border border-slate-300 bg-white p-1.5 text-xs text-[#64748b] file:mr-3 file:border-0 file:bg-[#0f172a] file:text-white file:px-3 file:py-1.5 file:text-xs file:font-semibold hover:file:bg-[#0084f4] file:cursor-pointer cursor-pointer">
                    <p class="text-[11px] text-[#64748b]">Otomatis dikonversi ke WebP (maks. 3MB).</p>
                </div>
            </div>

            {{-- Panel 3: Kategori & Atribut --}}
            <div class="p-5 space-y-4">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0f172a]">Kategori &amp; Atribut</p>
                <div class="space-y-1.5">
                    <x-ui.label>Kategori Karya</x-ui.label>
                    <x-ui.select name="category">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->value }}" @selected(old('category', $item->category?->value) === $cat->value)>{{ $cat->label() }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
                <div class="space-y-1.5">
                    <x-ui.label>Periode / Tahun</x-ui.label>
                    <x-ui.input type="text" name="period_label" value="{{ old('period_label', $item->period_label) }}" placeholder="Contoh: UKK 2026" class="bg-white!" />
                </div>
                <div class="space-y-1.5">
                    <x-ui.label>Instansi / Mitra PKL</x-ui.label>
                    <x-ui.input type="text" name="organization_name" value="{{ old('organization_name', $item->organization_name) }}" placeholder="Nama perusahaan atau lab sekolah" class="bg-white!" />
                </div>
            </div>

            {{-- Panel 4: Tag Kata Kunci & Keahlian --}}
            <div class="p-5 space-y-4">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0f172a]">Kata Kunci &amp; Keahlian</p>
                <div class="space-y-1.5">
                    <x-ui.label>Kata Kunci Topik (pisahkan koma)</x-ui.label>
                    <x-ui.input type="text" name="keywords" value="{{ old('keywords', $item->keywords) }}" placeholder="Laravel, Inventaris Lab, UKK RPL" class="bg-white!" />
                </div>
                <div class="space-y-2">
                    <x-ui.label>Pilih Keahlian Terkait</x-ui.label>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($skills as $skill)
                            <label class="inline-flex items-center gap-1.5 text-xs text-[#0f172a] border border-slate-300 bg-white px-2.5 py-1.5 cursor-pointer hover:border-[#0084f4] transition">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $selectedSkills)) class="rounded-none border-slate-300 text-[#0084f4]">
                                <span>{{ $skill->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>
    </div>
</form>
@endsection

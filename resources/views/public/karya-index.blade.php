@extends('layouts.app')

@section('title', 'Galeri Karya Siswa & Alumni — SMK Negeri 1 Purwokerto')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="Etalase karya proyek kelas, PKL industri, dan uji kompetensi keahlian siswa serta alumni SMK Negeri 1 Purwokerto yang tervalidasi guru produktif.">
    <link rel="canonical" href="{{ route('public.karya.index') }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('hero_header')
<x-public.page-hero
    active="karya"
    title="Galeri Karya Siswa & Alumni"
    subtitle="Studi kasus proyek praktik, PKL industri, dan UKK dari seluruh kompetensi keahlian."
>
    <form method="GET" action="{{ route('public.karya.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul karya, teknologi, atau siswa..."
            aria-label="Cari karya"
            class="rounded-none bg-white border border-slate-300 px-4 py-2.5 text-[#0f172a] placeholder:text-[#64748b] focus:border-[#0084f4] focus:outline-none">

        <x-ui.dropdown-select
            name="jurusan"
            :value="request('jurusan')"
            placeholder="Semua Jurusan"
            ariaLabel="Filter jurusan"
            rounded="rounded-none"
            :options="$majors->mapWithKeys(fn ($m) => [$m->slug => $m->code.' — '.$m->name])->all()"
        />

        <x-ui.dropdown-select
            name="kategori"
            :value="request('kategori')"
            placeholder="Semua Kategori"
            ariaLabel="Filter kategori"
            rounded="rounded-none"
            :options="collect($categories)->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all()"
        />

        <button type="submit" data-motion-press
            class="inline-flex items-center justify-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-5 py-2.5 text-xs font-semibold transition cursor-pointer">
            <i data-lucide="search" class="h-3.5 w-3.5"></i>
            <span>Filter Galeri</span>
        </button>
    </form>
</x-public.page-hero>
@endsection

@section('content')
<div class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300">
        <div data-motion-reveal class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 bg-slate-300 gap-px">
            @forelse ($works as $work)
                @include('public.partials.work-card', ['work' => $work])
            @empty
                <div class="col-span-full bg-white p-12 text-center text-sm text-[#64748b]">
                    Tidak ada karya yang sesuai dengan kriteria pencarian Anda.
                </div>
            @endforelse
        </div>

        @if ($works->hasPages())
            <div class="border-t border-slate-300 px-6 sm:px-8 py-5 bg-[#fafbfc]">
                {{ $works->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Direktori Alumni & Talenta SMK')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="Direktori alumni dan talenta terverifikasi berdasarkan jurusan, angkatan, dan keahlian.">
    <link rel="canonical" href="{{ route('public.alumni.index') }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('hero_header')
<x-public.page-hero
    active="alumni"
    title="Direktori Alumni & Talenta SMK"
    subtitle="Menampilkan profil terverifikasi yang memenuhi standar kualitas dan persetujuan UU PDP."
>
    <form method="GET" action="{{ route('public.alumni.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / keahlian..."
            aria-label="Cari nama atau keahlian"
            class="rounded-none bg-white border border-slate-300 px-4 py-2.5 text-[#0f172a] placeholder:text-[#64748b] focus:border-[#0084f4] focus:outline-none">

        <x-ui.dropdown-select
            name="jurusan"
            :value="request('jurusan')"
            placeholder="Semua Jurusan"
            ariaLabel="Filter jurusan"
            rounded="rounded-none"
            :options="$majors->pluck('name', 'slug')->all()"
        />

        <x-ui.dropdown-select
            name="angkatan"
            :value="request('angkatan')"
            placeholder="Semua Angkatan"
            ariaLabel="Filter angkatan"
            rounded="rounded-none"
            :options="collect($cohorts)->mapWithKeys(fn ($y) => [(string) $y => 'Angkatan '.$y])->all()"
        />

        <button type="submit" data-motion-press
            class="inline-flex items-center justify-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-5 py-2.5 text-xs font-semibold transition cursor-pointer">
            <i data-lucide="search" class="h-3.5 w-3.5"></i>
            <span>Filter Direktori</span>
        </button>
    </form>
</x-public.page-hero>
@endsection

@section('content')
<div class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300">
        <div data-motion-reveal class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 bg-slate-300 gap-px">
            @forelse ($profiles as $card)
                @include('public.partials.profile-card', ['card' => $card])
            @empty
                <div class="col-span-full bg-white p-12 text-center text-sm text-[#64748b]">
                    Tidak ada profil alumni yang sesuai filter.
                </div>
            @endforelse
        </div>

        @if ($profiles->hasPages())
            <div class="border-t border-slate-300 px-6 sm:px-8 py-5 bg-[#fafbfc]">
                {{ $profiles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

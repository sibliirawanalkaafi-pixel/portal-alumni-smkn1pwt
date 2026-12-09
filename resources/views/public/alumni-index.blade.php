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

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div data-motion-reveal class="rounded-[28px] bg-[#f2f6fb] border border-[#0084f4]/10 p-6 sm:p-8 space-y-6">
        <div>
            <x-ui.badge variant="outline">
                <i data-lucide="users" class="h-3 w-3 text-[#0084f4]"></i>
                <span>Talenta Terkurasi</span>
            </x-ui.badge>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a] mt-2">Direktori Alumni &amp; Talenta SMK</h1>
            <p class="text-sm text-[#64748b] mt-1">Menampilkan profil terverifikasi yang memenuhi standar kualitas dan persetujuan UU PDP.</p>
        </div>

        <form method="GET" action="{{ route('public.alumni.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / keahlian..."
                aria-label="Cari nama atau keahlian"
                class="rounded-full bg-white border border-slate-200/75 px-4 py-2.5 text-[#0f172a] placeholder:text-[#64748b] focus:border-[#0084f4]">
            <select name="jurusan" aria-label="Filter jurusan" class="rounded-full bg-white border border-slate-200/75 px-4 py-2.5 text-[#0f172a] focus:border-[#0084f4]">
                <option value="">Semua Jurusan</option>
                @foreach ($majors as $major)
                    <option value="{{ $major->slug }}" @selected(request('jurusan') === $major->slug)>{{ $major->name }}</option>
                @endforeach
            </select>
            <select name="angkatan" aria-label="Filter angkatan" class="rounded-full bg-white border border-slate-200/75 px-4 py-2.5 text-[#0f172a] focus:border-[#0084f4]">
                <option value="">Semua Angkatan</option>
                @foreach ($cohorts as $year)
                    <option value="{{ $year }}" @selected((string) request('angkatan') === (string) $year)>Angkatan {{ $year }}</option>
                @endforeach
            </select>
            <x-ui.button type="submit" variant="default" size="lg" data-motion-press>
                <i data-lucide="search" class="h-3.5 w-3.5"></i>
                <span>Filter Direktori</span>
            </x-ui.button>
        </form>
    </div>

    <div data-motion-reveal class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($profiles as $card)
            @include('public.partials.profile-card', ['card' => $card])
        @empty
            <x-ui.card variant="default" padding="lg" class="col-span-full text-center text-sm text-[#64748b]">
                Tidak ada profil alumni yang sesuai filter.
            </x-ui.card>
        @endforelse
    </div>

    <div>
        {{ $profiles->links() }}
    </div>
</div>
@endsection

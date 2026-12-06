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
    <div class="rounded-[28px] bg-slate-100/80 border border-slate-200/80 p-6 sm:p-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-blue-600">
                    <span class="h-2 w-2 rounded-full bg-red-600"></span>
                    <span>Talenta Terkurasi</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Direktori Alumni &amp; Talenta SMK</h1>
                <p class="text-sm text-slate-600 mt-1">Menampilkan profil terverifikasi yang memenuhi standar kualitas dan persetujuan UU PDP.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('public.alumni.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-sm">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / keahlian..."
                class="rounded-full bg-white border border-slate-300 px-4 py-2.5 text-xs focus:border-blue-600 focus:outline-none">
            <select name="jurusan" class="rounded-full bg-white border border-slate-300 px-4 py-2.5 text-xs focus:border-blue-600 focus:outline-none">
                <option value="">Semua Jurusan</option>
                @foreach ($majors as $major)
                    <option value="{{ $major->slug }}" @selected(request('jurusan') === $major->slug)>{{ $major->name }}</option>
                @endforeach
            </select>
            <select name="angkatan" class="rounded-full bg-white border border-slate-300 px-4 py-2.5 text-xs focus:border-blue-600 focus:outline-none">
                <option value="">Semua Angkatan</option>
                @foreach ($cohorts as $year)
                    <option value="{{ $year }}" @selected((string) request('angkatan') === (string) $year)>Angkatan {{ $year }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-full bg-blue-600 hover:bg-red-600 text-white font-semibold px-5 py-2.5 text-xs transition cursor-pointer">Filter Direktori</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($profiles as $card)
            @include('public.partials.profile-card', ['card' => $card])
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                Tidak ada profil alumni yang sesuai filter.
            </div>
        @endforelse
    </div>

    <div>
        {{ $profiles->links() }}
    </div>
</div>
@endsection

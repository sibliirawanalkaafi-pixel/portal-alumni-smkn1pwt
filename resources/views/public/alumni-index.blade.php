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
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Direktori Alumni &amp; Talenta SMK</h1>
        <p class="text-sm text-slate-600 mt-1">Menampilkan profil terverifikasi yang telah memenuhi standar kualitas dan persetujuan UU PDP.</p>
    </div>

    <form method="GET" action="{{ route('public.alumni.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 text-sm">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / keahlian..." class="rounded-lg border border-slate-300 px-3 py-2">
        <select name="jurusan" class="rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Semua Jurusan</option>
            @foreach ($majors as $major)
                <option value="{{ $major->slug }}" @selected(request('jurusan') === $major->slug)>{{ $major->name }}</option>
            @endforeach
        </select>
        <select name="angkatan" class="rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Semua Angkatan</option>
            @foreach ($cohorts as $year)
                <option value="{{ $year }}" @selected((string) request('angkatan') === (string) $year)>Angkatan {{ $year }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 cursor-pointer">Filter</button>
    </form>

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

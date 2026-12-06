@extends('layouts.app')

@section('title', 'Alumni Angkatan '.$year.' — Portal Alumni SMK')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <link rel="canonical" href="{{ route('public.angkatan.show', $year) }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Alumni &amp; Siswa Angkatan {{ $year }}</h1>
        <p class="text-sm text-slate-600 mt-1">Daftar profil terverifikasi dari angkatan tahun {{ $year }}.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($profiles as $card)
            @include('public.partials.profile-card', ['card' => $card])
        @empty
            <p class="text-sm text-slate-500">Belum ada profil terpublikasi pada angkatan ini.</p>
        @endforelse
    </div>
</div>
@endsection

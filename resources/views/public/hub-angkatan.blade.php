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
    <div data-motion-reveal class="rounded-[28px] bg-[#f2f6fb] border border-[#0084f4]/10 p-6 sm:p-8 space-y-2">
        <x-ui.badge variant="outline" class="text-[#0084f4]">Hub Angkatan</x-ui.badge>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a]">Alumni &amp; Siswa Angkatan {{ $year }}</h1>
        <p class="text-sm text-[#64748b]">Daftar profil terverifikasi dari angkatan tahun {{ $year }}.</p>
    </div>

    <div data-motion-reveal class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($profiles as $card)
            @include('public.partials.profile-card', ['card' => $card])
        @empty
            <p class="text-sm text-[#64748b]">Belum ada profil terpublikasi pada angkatan ini.</p>
        @endforelse
    </div>
</div>
@endsection

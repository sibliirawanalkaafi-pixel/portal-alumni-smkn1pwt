@extends('layouts.app')

@section('title', $major->name.' ('.$major->code.') — Direktori Alumni SMK')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="{{ $major->description }}">
    <link rel="canonical" href="{{ route('public.jurusan.show', $major->slug) }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="bg-white rounded-[28px] border border-slate-200/80 p-6 sm:p-8 relative overflow-hidden">
        <div class="absolute top-0 inset-x-0 h-1.5 tri-accent-bar"></div>
        <span class="inline-block px-3 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs font-bold mt-1">{{ $major->code }}</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $major->name }}</h1>
        @if ($major->description)
            <p class="text-sm text-slate-600 mt-2">{{ $major->description }}</p>
        @endif
        @if ($major->competency_summary)
            <p class="text-xs text-slate-500 mt-2"><strong>Kompetensi Inti:</strong> {{ $major->competency_summary }}</p>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($profiles as $card)
            @include('public.partials.profile-card', ['card' => $card])
        @empty
            <p class="text-sm text-slate-500">Belum ada profil alumni terpublikasi di jurusan ini.</p>
        @endforelse
    </div>
</div>
@endsection

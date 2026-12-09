@extends('layouts.app')

@section('title', $major->name.' ('.$major->code.') â€” Direktori Alumni SMK')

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
    <div data-motion-reveal class="bg-[#f2f6fb] rounded-none border border-[#0084f4]/10 p-6 sm:p-8 space-y-3">
        <x-ui.badge variant="outline" class="text-[#0084f4] font-bold">{{ $major->code }}</x-ui.badge>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a]">{{ $major->name }}</h1>
        @if ($major->description)
            <p class="text-sm text-[#64748b]">{{ $major->description }}</p>
        @endif
        @if ($major->competency_summary)
            <p class="text-xs text-[#0f172a] bg-white rounded-none border border-slate-200/75 px-4 py-2.5">
                <strong>Kompetensi Inti:</strong> {{ $major->competency_summary }}
            </p>
        @endif
    </div>

    <div data-motion-reveal class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($profiles as $card)
            @include('public.partials.profile-card', ['card' => $card])
        @empty
            <p class="text-sm text-[#64748b]">Belum ada profil alumni terpublikasi di jurusan ini.</p>
        @endforelse
    </div>
</div>
@endsection

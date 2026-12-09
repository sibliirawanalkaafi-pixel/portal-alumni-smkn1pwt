@extends('layouts.app')

@section('title', 'Keahlian '.$skill->name.' â€” Direktori Alumni SMK')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <link rel="canonical" href="{{ route('public.keahlian.show', $skill->slug) }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div data-motion-reveal class="rounded-none bg-[#f2f6fb] border border-[#0084f4]/10 p-6 sm:p-8 space-y-2">
        <x-ui.badge variant="outline" class="text-[#0084f4]">{{ $skill->category ?? 'Keahlian' }}</x-ui.badge>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a]">Talenta &amp; Karya Keahlian {{ $skill->name }}</h1>
    </div>

    <section data-motion-reveal class="space-y-4">
        <h2 class="text-lg font-bold text-[#0f172a]">Profil Alumni</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($profiles as $card)
                @include('public.partials.profile-card', ['card' => $card])
            @empty
                <p class="text-sm text-[#64748b]">Belum ada profil publik untuk keahlian ini.</p>
            @endforelse
        </div>
    </section>

    <section data-motion-reveal class="space-y-4">
        <h2 class="text-lg font-bold text-[#0f172a]">Karya Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($works as $work)
                <a href="{{ route('public.karya.show', $work['slug']) }}" class="bg-white rounded-none border border-slate-200/75 p-5 hover:border-[#0084f4]/40 transition">
                    <span class="text-xs text-[#0084f4] font-semibold">{{ $work['category_label'] }}</span>
                    <h3 class="font-bold text-[#0f172a] mt-1">{{ $work['title'] }}</h3>
                    <p class="text-xs text-[#64748b] mt-1">Oleh {{ $work['owner_name'] }}</p>
                </a>
            @empty
                <p class="text-sm text-[#64748b]">Belum ada karya terkait keahlian ini.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection

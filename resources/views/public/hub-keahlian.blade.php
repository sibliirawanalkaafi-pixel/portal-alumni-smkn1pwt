@extends('layouts.app')

@section('title', 'Keahlian '.$skill->name.' — Direktori Alumni SMK')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <link rel="canonical" href="{{ route('public.keahlian.show', $skill->slug) }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="rounded-[28px] bg-slate-100/80 border border-slate-200/80 p-6 sm:p-8">
        <span class="inline-block px-3 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">{{ $skill->category ?? 'Keahlian' }}</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Talenta &amp; Karya Keahlian {{ $skill->name }}</h1>
    </div>

    <section class="space-y-4">
        <h2 class="text-lg font-extrabold text-slate-900">Profil Alumni</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($profiles as $card)
                @include('public.partials.profile-card', ['card' => $card])
            @empty
                <p class="text-sm text-slate-500">Belum ada profil publik untuk keahlian ini.</p>
            @endforelse
        </div>
    </section>

    <section class="space-y-4">
        <h2 class="text-lg font-extrabold text-slate-900">Karya Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($works as $work)
                <a href="{{ route('public.karya.show', $work['slug']) }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-blue-400 transition">
                    <span class="text-xs text-blue-600 font-bold">{{ $work['category_label'] }}</span>
                    <h3 class="font-bold text-slate-900 mt-1">{{ $work['title'] }}</h3>
                    <p class="text-xs text-slate-500 mt-1">Oleh {{ $work['owner_name'] }}</p>
                </a>
            @empty
                <p class="text-sm text-slate-500">Belum ada karya terkait keahlian ini.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection

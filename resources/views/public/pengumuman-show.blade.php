@extends('layouts.app')

@section('title', $announcement->title.' â€” SMK Negeri 1 Purwokerto')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="{{ $announcement->summary }}">
    <link rel="canonical" href="{{ route('public.pengumuman.show', $announcement->slug) }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <nav aria-label="Breadcrumb" class="text-xs text-[#64748b] flex flex-wrap gap-1.5">
        <a href="{{ url('/') }}" class="hover:text-[#0084f4] transition">Beranda</a>
        <span>/</span>
        <a href="{{ route('public.pengumuman.index') }}" class="hover:text-[#0084f4] transition">Pengumuman</a>
        <span>/</span>
        <span class="text-[#0f172a] font-semibold truncate max-w-xs">{{ $announcement->title }}</span>
    </nav>

    <x-ui.card data-motion-reveal variant="elevated" padding="lg" class="space-y-6">
        <header class="space-y-3 border-b border-slate-200/75 pb-5">
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                <x-ui.badge variant="default">{{ $announcement->category->label() }}</x-ui.badge>
                @if ($announcement->is_pinned)
                    <x-ui.badge variant="secondary">Penting</x-ui.badge>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0f172a]">{{ $announcement->title }}</h1>
            <p class="text-xs text-[#64748b]">
                Dipublikasikan oleh <strong class="text-[#0f172a]">{{ $authorName }}</strong>
                &middot; {{ $announcement->published_at?->format('d M Y, H:i') }} WIB
            </p>
        </header>

        <p class="text-sm font-medium text-[#0f172a] bg-[#f2f6fb] rounded-none p-4 leading-relaxed text-justify">
            {{ $announcement->summary }}
        </p>

        <div class="text-sm text-[#0f172a] leading-relaxed whitespace-pre-line space-y-4 text-justify">
            {{ $announcement->body }}
        </div>

        <footer class="pt-5 border-t border-slate-200/75 flex items-center justify-between text-xs">
            <a href="{{ route('public.pengumuman.index') }}" class="font-semibold text-[#0084f4] hover:text-[#0267c1] transition">
                Kembali ke daftar pengumuman
            </a>
            <a href="{{ route('cek-kelulusan.show') }}" class="inline-flex items-center gap-1 font-semibold text-[#0f172a] hover:text-[#0084f4] transition">
                <span>Buka Cek Kelulusan</span>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
            </a>
        </footer>
    </x-ui.card>
</div>
@endsection

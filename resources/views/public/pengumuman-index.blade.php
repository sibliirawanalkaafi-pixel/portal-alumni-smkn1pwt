@extends('layouts.app')

@section('title', 'Pengumuman Sekolah & Info BKK — SMK Negeri 1 Purwokerto')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="Arsip pengumuman resmi SMK Negeri 1 Purwokerto terkait kelulusan, SKL digital, agenda akademik, dan info lowongan BKK.">
    <link rel="canonical" href="{{ route('public.pengumuman.index') }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('hero_header')
<x-public.page-hero
    active="pengumuman"
    title="Pengumuman & Info BKK"
    subtitle="Pembaruan resmi Tata Usaha, jadwal akademik, dan informasi mitra industri Bursa Kerja Khusus."
>
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
        <a href="{{ route('public.pengumuman.index') }}"
            class="px-4 py-2 border transition {{ $activeCategory === null ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'bg-white border-slate-300 text-[#475569] hover:border-[#0f172a] hover:text-[#0f172a]' }}">
            Semua Kategori
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('public.pengumuman.index', ['kategori' => $category->value]) }}"
                class="px-4 py-2 border transition {{ $activeCategory === $category ? 'bg-[#0f172a] border-[#0f172a] text-white' : 'bg-white border-slate-300 text-[#475569] hover:border-[#0f172a] hover:text-[#0f172a]' }}">
                {{ $category->label() }}
            </a>
        @endforeach
    </div>
</x-public.page-hero>
@endsection

@section('content')
<div class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300">
        <div data-motion-reveal class="divide-y divide-slate-300">
            @forelse ($announcements as $announcement)
                <article class="group p-8 sm:p-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6 hover:bg-[#fafbfc] transition">
                    <div class="space-y-2.5 max-w-3xl">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                            <x-ui.badge variant="default">{{ $announcement->category->label() }}</x-ui.badge>
                            @if ($announcement->is_pinned)
                                <x-ui.badge variant="secondary">Penting</x-ui.badge>
                            @endif
                            <span class="text-[#64748b] font-normal">{{ $announcement->published_at?->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-[#0f172a] leading-snug">
                            <a href="{{ route('public.pengumuman.show', $announcement->slug) }}" class="group-hover:text-[#0084f4] transition">
                                {{ $announcement->title }}
                            </a>
                        </h2>
                        <p class="text-sm text-[#64748b] leading-relaxed">{{ $announcement->summary }}</p>
                    </div>

                    <a href="{{ route('public.pengumuman.show', $announcement->slug) }}" aria-label="Baca {{ $announcement->title }}"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 text-[#0084f4] group-hover:border-[#0084f4] group-hover:bg-[#0084f4] group-hover:text-white transition shrink-0">
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </a>
                </article>
            @empty
                <div class="p-12 text-center text-sm text-[#64748b]">
                    Belum ada pengumuman pada kategori ini.
                </div>
            @endforelse
        </div>

        @if ($announcements->hasPages())
            <div class="border-t border-slate-300 px-6 sm:px-8 py-5 bg-[#fafbfc]">
                {{ $announcements->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

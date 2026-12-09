@extends('layouts.app')

@section('title', 'Pengumuman Sekolah & Info BKK — SMK Negeri 1 Nusantara')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="Arsip pengumuman resmi SMK Negeri 1 Nusantara terkait kelulusan, SKL digital, agenda akademik, dan info lowongan BKK.">
    <link rel="canonical" href="{{ route('public.pengumuman.index') }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div data-motion-reveal class="rounded-[28px] bg-[#f2f6fb] border border-[#0084f4]/10 p-6 sm:p-8 space-y-5">
        <div class="space-y-1">
            <x-ui.badge variant="outline">
                <i data-lucide="megaphone" class="h-3 w-3 text-[#0084f4]"></i>
                <span>Informasi Resmi Sekolah</span>
            </x-ui.badge>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0f172a]">Pengumuman &amp; Info BKK</h1>
            <p class="text-sm text-[#64748b]">Pembaruan resmi Tata Usaha, jadwal akademik, dan informasi mitra industri Bursa Kerja Khusus.</p>
        </div>

        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('public.pengumuman.index') }}"
                class="px-3.5 py-1.5 rounded-full border transition {{ $activeCategory === null ? 'bg-[#0084f4] border-[#0084f4] text-white' : 'bg-white border-slate-200/75 text-[#64748b] hover:text-[#0f172a]' }}">
                Semua Kategori
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('public.pengumuman.index', ['kategori' => $category->value]) }}"
                    class="px-3.5 py-1.5 rounded-full border transition {{ $activeCategory === $category ? 'bg-[#0084f4] border-[#0084f4] text-white' : 'bg-white border-slate-200/75 text-[#64748b] hover:text-[#0f172a]' }}">
                    {{ $category->label() }}
                </a>
            @endforeach
        </div>
    </div>

    <div data-motion-reveal class="space-y-4">
        @forelse ($announcements as $announcement)
            <x-ui.card variant="default" padding="md" class="space-y-2.5 hover:border-[#0084f4]/40 transition">
                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                    <x-ui.badge variant="default">{{ $announcement->category->label() }}</x-ui.badge>
                    @if ($announcement->is_pinned)
                        <x-ui.badge variant="secondary">Penting</x-ui.badge>
                    @endif
                    <span class="text-[#64748b] font-normal">{{ $announcement->published_at?->format('d M Y, H:i') }} WIB</span>
                </div>
                <h2 class="text-lg font-bold text-[#0f172a]">
                    <a href="{{ route('public.pengumuman.show', $announcement->slug) }}" class="hover:text-[#0084f4] transition">
                        {{ $announcement->title }}
                    </a>
                </h2>
                <p class="text-sm text-[#64748b] leading-relaxed">{{ $announcement->summary }}</p>
                <div class="pt-1">
                    <a href="{{ route('public.pengumuman.show', $announcement->slug) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#0084f4] hover:text-[#0267c1] transition">
                        <span>Baca selengkapnya</span>
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </x-ui.card>
        @empty
            <x-ui.card variant="default" padding="lg" class="text-center text-sm text-[#64748b]">
                Belum ada pengumuman pada kategori ini.
            </x-ui.card>
        @endforelse
    </div>

    <div>
        {{ $announcements->links() }}
    </div>
</div>
@endsection

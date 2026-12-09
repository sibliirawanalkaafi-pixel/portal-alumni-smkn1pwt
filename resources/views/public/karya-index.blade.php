@extends('layouts.app')

@section('title', 'Galeri Karya Siswa & Alumni — SMK Negeri 1 Nusantara')

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="Etalase karya proyek kelas, PKL industri, dan uji kompetensi keahlian siswa serta alumni SMK Negeri 1 Nusantara yang tervalidasi guru produktif.">
    <link rel="canonical" href="{{ route('public.karya.index') }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div data-motion-reveal class="rounded-[28px] bg-[#f2f6fb] border border-[#0084f4]/10 p-6 sm:p-8 space-y-6">
        <div class="space-y-1">
            <x-ui.badge variant="outline">
                <i data-lucide="book-open" class="h-3 w-3 text-[#0084f4]"></i>
                <span>Etalase Karya Tervalidasi</span>
            </x-ui.badge>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0f172a]">Galeri Karya Siswa &amp; Alumni</h1>
            <p class="text-sm text-[#64748b]">Studi kasus proyek praktik, PKL industri, dan UKK dari seluruh kompetensi keahlian.</p>
        </div>

        <form method="GET" action="{{ route('public.karya.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul karya, teknologi, atau siswa..."
                aria-label="Cari karya"
                class="rounded-full bg-white border border-slate-200/75 px-4 py-2.5 text-[#0f172a] placeholder:text-[#64748b] focus:border-[#0084f4]">

            <select name="jurusan" aria-label="Filter jurusan" class="rounded-full bg-white border border-slate-200/75 px-4 py-2.5 text-[#0f172a] focus:border-[#0084f4]">
                <option value="">Semua Jurusan</option>
                @foreach ($majors as $major)
                    <option value="{{ $major->slug }}" @selected(request('jurusan') === $major->slug)>{{ $major->code }} &mdash; {{ $major->name }}</option>
                @endforeach
            </select>

            <select name="kategori" aria-label="Filter kategori" class="rounded-full bg-white border border-slate-200/75 px-4 py-2.5 text-[#0f172a] focus:border-[#0084f4]">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->value }}" @selected(request('kategori') === $category->value)>{{ $category->label() }}</option>
                @endforeach
            </select>

            <x-ui.button type="submit" variant="default" size="lg" data-motion-press>
                <i data-lucide="search" class="h-3.5 w-3.5"></i>
                <span>Filter Galeri</span>
            </x-ui.button>
        </form>
    </div>

    <div data-motion-reveal class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($works as $work)
            @include('public.partials.work-card', ['work' => $work])
        @empty
            <x-ui.card variant="default" padding="lg" class="col-span-full text-center text-sm text-[#64748b]">
                Tidak ada karya yang sesuai dengan kriteria pencarian Anda.
            </x-ui.card>
        @endforelse
    </div>

    <div>
        {{ $works->links() }}
    </div>
</div>
@endsection

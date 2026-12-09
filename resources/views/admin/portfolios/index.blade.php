@extends('layouts.dashboard')

@section('title', 'Kelola Karya & Take Down — Admin TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <x-ui.badge variant="default">Moderasi Konten</x-ui.badge>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a] mt-1.5">Kelola Karya &amp; Take Down</h1>
            <p class="text-sm text-[#64748b] mt-1">Pantau seluruh karya siswa/alumni, lakukan take down apabila konten tidak sesuai pedoman sekolah, serta moderasi komentar publik.</p>
        </div>
        <div class="grid grid-cols-3 border border-slate-300 divide-x divide-slate-300 bg-white text-center text-xs">
            <div class="px-4 py-2.5">
                <p class="text-[#64748b]">Total Karya</p>
                <p class="text-base font-bold text-[#0f172a]">{{ $stats['total'] }}</p>
            </div>
            <div class="px-4 py-2.5">
                <p class="text-[#64748b]">Di-Take Down</p>
                <p class="text-base font-bold text-rose-600">{{ $stats['taken_down'] }}</p>
            </div>
            <div class="px-4 py-2.5">
                <p class="text-[#64748b]">Komentar</p>
                <p class="text-base font-bold text-[#0084f4]">{{ $stats['comments'] }}</p>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.portfolios.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 border border-slate-300 bg-[#fafbfc] p-4 text-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul karya, kata kunci, atau siswa..."
            class="rounded-none bg-white border border-slate-300 px-3.5 py-2.5 text-[#0f172a] placeholder:text-[#64748b] focus:border-[#0084f4] focus:outline-none">

        <x-ui.select name="jurusan">
            <option value="">Semua Jurusan</option>
            @foreach ($majors as $major)
                <option value="{{ $major->slug }}" @selected(request('jurusan') === $major->slug)>{{ $major->code }} — {{ $major->name }}</option>
            @endforeach
        </x-ui.select>

        <x-ui.select name="status">
            <option value="all">Semua Status</option>
            <option value="active" @selected(request('status') === 'active')>Aktif (Tidak Di-Take Down)</option>
            <option value="taken_down" @selected(request('status') === 'taken_down')>Sedang Di-Take Down</option>
            <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
            <option value="submitted" @selected(request('status') === 'submitted')>Menunggu Review</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </x-ui.select>

        <button type="submit" class="bg-[#0f172a] hover:bg-[#0084f4] text-white px-4 py-2.5 font-semibold transition cursor-pointer">
            Filter Karya
        </button>
    </form>

    <div class="border border-slate-300 bg-white overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead class="bg-[#fafbfc] border-b border-slate-300 text-[#64748b] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 font-bold">Karya &amp; Pembuat</th>
                    <th class="px-4 py-3 font-bold">Kategori / Jurusan</th>
                    <th class="px-4 py-3 font-bold">Statistik</th>
                    <th class="px-4 py-3 font-bold">Status</th>
                    <th class="px-4 py-3 font-bold text-right">Aksi Moderasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($items as $item)
                    <tr class="hover:bg-[#fafbfc]">
                        <td class="px-4 py-3.5 max-w-sm">
                            <p class="font-bold text-sm text-[#0f172a]">{{ $item->title }}</p>
                            <p class="text-[#64748b] mt-0.5">{{ $item->studentProfile?->user?->name ?? '-' }} &middot; {{ $item->period_label ?: '-' }}</p>
                            @if ($item->isTakenDown())
                                <p class="mt-1.5 text-[11px] text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-1">
                                    <strong>Alasan Take Down:</strong> {{ $item->taken_down_reason }}
                                </p>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="font-semibold text-[#0f172a]">{{ $item->category->label() }}</span>
                            <p class="text-[#64748b]">{{ $item->studentProfile?->major?->code ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-[#64748b]">
                            <p>{{ number_format($item->views_count) }} dilihat &middot; {{ number_format($item->likes_count) }} suka</p>
                            <p>{{ $item->comments_count }} komentar</p>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap space-y-1">
                            <x-ui.badge :variant="$item->isTakenDown() ? 'destructive' : 'default'">
                                {{ $item->isTakenDown() ? 'Di-Take Down' : $item->approval_status->label() }}
                            </x-ui.badge>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if ($item->isTakenDown())
                                <form method="POST" action="{{ route('admin.portfolios.restore', $item) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="border border-slate-300 bg-white hover:border-[#16a34a] hover:text-[#16a34a] text-[#0f172a] px-3 py-1.5 font-semibold transition cursor-pointer">
                                        Pulihkan Karya
                                    </button>
                                </form>
                            @else
                                <div x-data="{ open: false }" class="inline-block text-left">
                                    <button type="button" @click="open = !open"
                                        class="border border-rose-300 bg-white hover:bg-rose-600 hover:text-white text-rose-600 px-3 py-1.5 font-semibold transition cursor-pointer">
                                        Take Down
                                    </button>
                                    <form x-show="open" x-cloak method="POST" action="{{ route('admin.portfolios.take-down', $item) }}"
                                        class="mt-2 p-3 border border-slate-300 bg-[#fafbfc] space-y-2 w-64 text-left">
                                        @csrf
                                        <label class="block text-[11px] font-semibold text-[#0f172a]">Alasan Take Down</label>
                                        <input type="text" name="taken_down_reason" required placeholder="Contoh: Konten tidak sesuai etika sekolah"
                                            class="w-full border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-rose-500 focus:outline-none">
                                        <div class="flex justify-end gap-1.5">
                                            <button type="button" @click="open = false" class="px-2.5 py-1 border border-slate-300 bg-white text-[#64748b] cursor-pointer">Batal</button>
                                            <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white font-semibold cursor-pointer">Konfirmasi</button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-[#64748b]">Belum ada data karya.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($items->hasPages())
        <div>{{ $items->links() }}</div>
    @endif

    <div class="border border-slate-300 bg-white">
        <div class="px-5 py-3.5 border-b border-slate-300 bg-[#fafbfc] flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#0f172a]">Komentar Publik Terbaru</h2>
            <span class="text-xs text-[#64748b]">Hapus komentar jika melanggar aturan</span>
        </div>
        <div class="divide-y divide-slate-200 text-xs">
            @forelse ($recentComments as $comment)
                <div class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-3">
                    <div class="space-y-0.5 max-w-2xl">
                        <p class="font-semibold text-[#0f172a]">
                            {{ $comment->author_name }}
                            <span class="text-[#64748b] font-normal">pada</span>
                            <span class="text-[#0084f4]">{{ $comment->portfolioItem?->title ?? 'Karya' }}</span>
                        </p>
                        <p class="text-[#475569]">{{ $comment->body }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="border border-rose-300 text-rose-600 hover:bg-rose-600 hover:text-white px-3 py-1.5 font-semibold transition cursor-pointer">
                            Hapus Komentar
                        </button>
                    </form>
                </div>
            @empty
                <div class="px-5 py-6 text-center text-[#64748b]">Belum ada komentar publik.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Logbook Karya & Proyek')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Logbook Karya &amp; Proyek</h1>
            <p class="text-sm text-slate-600">Bangun portofolio proyek sekolah, PKL, UKK, hingga karya mandiri alumni.</p>
        </div>
        <a href="{{ route('portal.portfolios.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">+ Tambah Karya</a>
    </div>

    <div class="space-y-4">
        @forelse ($items as $item)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-bold text-slate-900">{{ $item->title }}</h2>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $item->category->label() }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $item->approval_status->label() }}</span>
                        @if ($item->is_locked)
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Terkunci Sekolah</span>
                        @endif
                        @if ($item->is_hidden_by_owner)
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">Disembunyikan</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500">Total narasi: {{ $item->combinedNarrativeWordCount() }} kata &bull; Sumber: {{ $item->source_type->value }}</p>
                    @if ($item->teacher_endorsement_note)
                        <p class="text-xs text-emerald-700 bg-emerald-50 rounded px-2.5 py-1 inline-block">Catatan Guru: {{ $item->teacher_endorsement_note }}</p>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    @if (! $item->is_locked)
                        <a href="{{ route('portal.portfolios.edit', $item) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-semibold text-slate-800">Edit</a>
                        @if (in_array($item->approval_status->value, ['draft', 'revision_needed']))
                            <form method="POST" action="{{ route('portal.portfolios.submit', $item) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-semibold cursor-pointer">Ajukan Review</button>
                            </form>
                        @endif
                    @endif
                    <form method="POST" action="{{ route('portal.portfolios.toggle-hidden', $item) }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 font-semibold text-slate-700 cursor-pointer">
                            {{ $item->is_hidden_by_owner ? 'Tampilkan' : 'Sembunyikan' }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                Belum ada karya di logbook Anda.
            </div>
        @endforelse
    </div>
</div>
@endsection

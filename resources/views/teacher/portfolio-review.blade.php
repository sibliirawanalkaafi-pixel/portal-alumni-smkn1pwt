@extends('layouts.app')

@section('title', 'Review Karya Siswa')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <h1 class="text-2xl font-bold text-slate-900">{{ $portfolio->title }}</h1>
    <p class="text-sm text-slate-600">Oleh {{ $portfolio->studentProfile->user->name }} ({{ $portfolio->studentProfile->major->name }})</p>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 text-sm">
        <div>
            <h2 class="font-bold text-slate-800">Masalah</h2>
            <p class="text-slate-700 mt-1">{{ $portfolio->problem_statement }}</p>
        </div>
        <div>
            <h2 class="font-bold text-slate-800">Proses &amp; Peran</h2>
            <p class="text-slate-700 mt-1">{{ $portfolio->process_and_role }}</p>
        </div>
        <div>
            <h2 class="font-bold text-slate-800">Hasil</h2>
            <p class="text-slate-700 mt-1">{{ $portfolio->outcome_summary }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('teacher.portfolios.decide', $portfolio) }}" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Endorsement Guru Produktif</label>
            <textarea name="teacher_endorsement_note" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('teacher_endorsement_note', $portfolio->teacher_endorsement_note) }}</textarea>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="submit" name="decision" value="approved" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold cursor-pointer">Setujui (Approve)</button>
            <button type="submit" name="decision" value="revision_needed" class="px-4 py-2 rounded-lg bg-amber-500 text-white text-sm font-semibold cursor-pointer">Minta Revisi</button>
            <button type="submit" name="decision" value="rejected" class="px-4 py-2 rounded-lg bg-rose-600 text-white text-sm font-semibold cursor-pointer">Tolak</button>
        </div>
    </form>
</div>
@endsection

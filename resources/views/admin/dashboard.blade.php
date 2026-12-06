@extends('layouts.app')

@section('title', 'Panel Admin TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Panel Administrasi Tata Usaha</h1>
            <p class="text-sm text-slate-600 mt-1">Kelola data kelulusan, nomor SKL, dan penguncian rekam jejak alumni.</p>
        </div>
        <a href="{{ route('admin.graduations.index') }}" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
            Kelola Kelulusan &amp; Kunci Batch
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Siswa Aktif</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $activeStudentsCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Alumni Lulus</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $graduatedCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Data Kelulusan</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $graduationRecordsCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Record Terkunci</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $lockedRecordsCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Jurusan</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $majorsCount }}</p>
        </div>
    </div>
</div>
@endsection

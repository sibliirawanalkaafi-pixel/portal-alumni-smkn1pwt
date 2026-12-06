@extends('layouts.app')

@section('title', 'Masuk Portal — Portal Alumni SMK')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-[28px] border border-slate-200/80 shadow-sm p-6 sm:p-8 relative overflow-hidden">
        <div class="absolute top-0 inset-x-0 h-1.5 tri-accent-bar"></div>
        <span class="inline-block px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[11px] font-bold mt-1">Akses Portal</span>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-2">Masuk Portal</h1>
        <p class="text-sm text-slate-600 mt-1">Gunakan <strong>NISN (10 digit)</strong> untuk siswa atau <strong>Email</strong> untuk alumni, guru, dan admin TU.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="identifier" class="block text-xs font-bold text-slate-700 mb-1">NISN atau Email</label>
                <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required autofocus
                    placeholder="Contoh: 0081234561 atau email@domain.com"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-blue-600">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                class="w-full rounded-full bg-slate-950 hover:bg-blue-600 text-white font-semibold py-2.5 text-sm transition cursor-pointer">
                Masuk Sekarang &rarr;
            </button>
        </form>
    </div>
</div>
@endsection

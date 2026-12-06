@extends('layouts.app')

@section('title', 'Masuk Portal — Portal Alumni SMK')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-slate-900">Masuk Portal</h1>
        <p class="text-sm text-slate-600 mt-1">Gunakan <strong>NISN (10 digit)</strong> untuk siswa atau <strong>Email</strong> untuk alumni, guru, dan admin TU.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="identifier" class="block text-sm font-medium text-slate-700 mb-1">NISN atau Email</label>
                <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required autofocus
                    placeholder="Contoh: 0081234561 atau email@domain.com"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-indigo-600">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 text-sm transition cursor-pointer">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection

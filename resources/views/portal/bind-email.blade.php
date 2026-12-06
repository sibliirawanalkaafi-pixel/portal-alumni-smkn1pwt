@extends('layouts.app')

@section('title', 'Tautkan Email Pribadi — Portal Alumni SMK')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-amber-200 shadow-sm p-6 sm:p-8">
        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Wajib Setelah Kelulusan</span>
        <h1 class="text-xl font-bold text-slate-900 mt-3">Tautkan Email Pribadi Aktif</h1>
        <p class="text-sm text-slate-600 mt-2">
            Halo <strong>{{ $user->name }}</strong>, status Anda kini telah resmi menjadi <strong>Alumni</strong>.
            Agar Anda tetap dapat mengakses portofolio dan memperbarui data karir setelah email sekolah dinonaktifkan, silakan tautkan email pribadi aktif Anda.
        </p>

        <form method="POST" action="{{ route('portal.bind-email.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="personal_email" class="block text-sm font-medium text-slate-700 mb-1">Email Pribadi</label>
                <input id="personal_email" name="personal_email" type="email" value="{{ old('personal_email') }}" required
                    placeholder="namaanda@gmail.com"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 text-sm transition cursor-pointer">
                Simpan &amp; Lanjutkan ke Portal
            </button>
        </form>
    </div>
</div>
@endsection

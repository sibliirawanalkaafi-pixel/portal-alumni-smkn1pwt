@extends('layouts.dashboard')

@section('title', 'Tautkan Email Pribadi â€” Portal Alumni SMK')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('portal.partials.nav')
@endsection

@section('content')
<div class="max-w-lg mx-auto py-6">
    <x-ui.card variant="elevated" padding="lg" class="space-y-4">
        <x-ui.badge variant="accent">Wajib Setelah Kelulusan</x-ui.badge>
        <h1 class="text-xl font-bold text-foreground">Tautkan Email Pribadi Aktif</h1>
        <p class="text-sm text-muted-foreground leading-relaxed">
            Halo <strong class="text-foreground">{{ $user->name }}</strong>, status Anda kini telah resmi menjadi <strong class="text-foreground">Alumni</strong>.
            Agar Anda tetap dapat mengakses portofolio dan memperbarui data karir setelah email sekolah dinonaktifkan, silakan tautkan email pribadi aktif Anda.
        </p>

        <form method="POST" action="{{ route('portal.bind-email.store') }}" class="pt-2 space-y-4">
            @csrf

            <div>
                <x-ui.label for="personal_email">Email Pribadi</x-ui.label>
                <x-ui.input id="personal_email" name="personal_email" type="email" value="{{ old('personal_email') }}" required
                    placeholder="namaanda@gmail.com" />
            </div>

            <x-ui.button type="submit" variant="primary" size="lg" class="w-full" data-motion-press>
                Simpan &amp; Lanjutkan ke Portal
            </x-ui.button>
        </form>
    </x-ui.card>
</div>
@endsection

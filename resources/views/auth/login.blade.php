@extends('layouts.app')

@section('title', 'Masuk Portal — Portal Alumni SMK')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <x-ui.card data-motion-reveal variant="elevated" padding="lg" class="space-y-5">
        <div>
            <x-ui.badge variant="default">
                <i data-lucide="log-in" class="h-3 w-3"></i>
                <span>Akses Portal</span>
            </x-ui.badge>
            <h1 class="text-2xl font-bold text-[#0f172a] mt-2">Masuk Portal</h1>
            <p class="text-sm text-[#64748b] mt-1">Gunakan <strong>NISN (10 digit)</strong> untuk siswa atau <strong>Email</strong> untuk alumni, guru, dan admin TU.</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <x-ui.label for="identifier">NISN atau Email</x-ui.label>
                <x-ui.input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required autofocus
                    placeholder="Contoh: 0081234561 atau email@domain.com" />
            </div>

            <div>
                <x-ui.label for="password">Kata Sandi</x-ui.label>
                <x-ui.input id="password" name="password" type="password" required />
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-[#64748b]">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#0084f4]">
                    <span>Ingat saya</span>
                </label>
            </div>

            <x-ui.button type="submit" variant="default" size="lg" class="w-full" data-motion-press>
                <i data-lucide="log-in" class="h-3.5 w-3.5"></i>
                <span>Masuk Sekarang</span>
            </x-ui.button>
        </form>
    </x-ui.card>
</div>
@endsection

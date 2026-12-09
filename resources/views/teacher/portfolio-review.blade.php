@extends('layouts.dashboard')

@section('title', 'Review Karya Siswa')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('teacher.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('teacher.dashboard')" variant="outline" size="md">
        Kembali ke Antrean
    </x-ui.button>
@endsection

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <x-ui.badge variant="accent">Review Karya Siswa</x-ui.badge>
        <h1 class="text-2xl font-bold text-foreground mt-1.5">{{ $portfolio->title }}</h1>
        <p class="text-xs text-muted-foreground mt-0.5">Oleh {{ $portfolio->studentProfile->user->name }} ({{ $portfolio->studentProfile->major->name }})</p>
    </div>

    <x-ui.card variant="default" padding="md" class="space-y-4 text-sm">
        <div>
            <h2 class="font-bold text-foreground">Masalah</h2>
            <p class="text-muted-foreground mt-1 leading-relaxed">{{ $portfolio->problem_statement }}</p>
        </div>
        <div>
            <h2 class="font-bold text-foreground">Proses &amp; Peran</h2>
            <p class="text-muted-foreground mt-1 leading-relaxed">{{ $portfolio->process_and_role }}</p>
        </div>
        <div>
            <h2 class="font-bold text-foreground">Hasil</h2>
            <p class="text-muted-foreground mt-1 leading-relaxed">{{ $portfolio->outcome_summary }}</p>
        </div>
    </x-ui.card>

    <form method="POST" action="{{ route('teacher.portfolios.decide', $portfolio) }}" class="bg-card rounded-none border border-border p-6 space-y-4">
        @csrf
        <div>
            <x-ui.label>Catatan Endorsement Guru Produktif</x-ui.label>
            <x-ui.textarea name="teacher_endorsement_note" rows="3">{{ old('teacher_endorsement_note', $portfolio->teacher_endorsement_note) }}</x-ui.textarea>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.button type="submit" name="decision" value="approved" variant="primary" size="md" data-motion-press>
                <i data-lucide="check" class="h-3.5 w-3.5"></i>
                <span>Setujui (Approve)</span>
            </x-ui.button>
            <x-ui.button type="submit" name="decision" value="revision_needed" variant="outline" size="md">
                Minta Revisi
            </x-ui.button>
            <x-ui.button type="submit" name="decision" value="rejected" variant="destructive" size="md">
                Tolak
            </x-ui.button>
        </div>
    </form>
</div>
@endsection

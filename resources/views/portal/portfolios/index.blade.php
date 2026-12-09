@extends('layouts.dashboard')

@section('title', 'Logbook Karya & Proyek')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('portal.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('portal.portfolios.create')" variant="primary" size="md" data-motion-press>
        <i data-lucide="plus" class="h-3.5 w-3.5"></i>
        <span>Tambah Karya</span>
    </x-ui.button>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <x-ui.badge variant="accent">Portofolio Siswa &amp; Alumni</x-ui.badge>
        <h1 class="text-2xl font-bold text-foreground mt-1.5">Logbook Karya &amp; Proyek</h1>
        <p class="text-xs text-muted-foreground mt-0.5">Bangun portofolio proyek sekolah, PKL, UKK, hingga karya mandiri alumni.</p>
    </div>

    <div class="space-y-4">
        @forelse ($items as $item)
            <x-ui.card variant="default" padding="md" class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-bold text-foreground">{{ $item->title }}</h2>
                        <x-ui.badge variant="outline">{{ $item->category->label() }}</x-ui.badge>
                        <x-ui.badge :variant="$item->approval_status->value === 'approved' ? 'ink' : 'accent'">
                            {{ $item->approval_status->label() }}
                        </x-ui.badge>
                        @if ($item->is_locked)
                            <x-ui.badge variant="secondary">Terkunci Sekolah</x-ui.badge>
                        @endif
                        @if ($item->is_hidden_by_owner)
                            <x-ui.badge variant="destructive">Disembunyikan</x-ui.badge>
                        @endif
                        @if ($item->isTakenDown())
                            <x-ui.badge variant="destructive">Di-Take Down Admin</x-ui.badge>
                        @endif
                    </div>
                    <p class="text-xs text-muted-foreground">Total narasi: {{ $item->combinedNarrativeWordCount() }} kata &middot; Sumber: {{ $item->source_type->value }}</p>
                    @if ($item->isTakenDown())
                        <x-ui.alert variant="destructive" class="text-xs px-3 py-1.5 inline-block">
                            <strong>Di-Take Down oleh Admin TU:</strong> {{ $item->taken_down_reason }}
                        </x-ui.alert>
                    @endif
                    @if ($item->teacher_endorsement_note)
                        <x-ui.alert variant="info" class="text-xs px-3 py-1.5 inline-block">
                            <strong>Catatan Guru:</strong> {{ $item->teacher_endorsement_note }}
                        </x-ui.alert>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    @if (! $item->is_locked)
                        <x-ui.button :href="route('portal.portfolios.edit', $item)" variant="outline" size="sm">
                            <i data-lucide="pencil" class="h-3 w-3"></i>
                            <span>Edit</span>
                        </x-ui.button>
                        @if (in_array($item->approval_status->value, ['draft', 'revision_needed']))
                            <form method="POST" action="{{ route('portal.portfolios.submit', $item) }}">
                                @csrf
                                <x-ui.button type="submit" variant="primary" size="sm">Ajukan Review</x-ui.button>
                            </form>
                        @endif
                    @endif
                    <form method="POST" action="{{ route('portal.portfolios.toggle-hidden', $item) }}">
                        @csrf
                        <x-ui.button type="submit" variant="outline" size="sm">
                            {{ $item->is_hidden_by_owner ? 'Tampilkan' : 'Sembunyikan' }}
                        </x-ui.button>
                    </form>
                </div>
            </x-ui.card>
        @empty
            <x-ui.card variant="default" padding="lg" class="text-center text-sm text-muted-foreground">
                Belum ada karya di logbook Anda.
            </x-ui.card>
        @endforelse
    </div>
</div>
@endsection

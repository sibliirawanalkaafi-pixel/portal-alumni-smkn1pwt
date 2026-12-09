@extends('layouts.dashboard')

@section('title', 'Kelola Pengumuman Sekolah â€” Admin TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('dashboard_cta')
    <x-ui.button :href="route('admin.announcements.create')" variant="primary" size="md" data-motion-press>
        <i data-lucide="plus" class="h-3.5 w-3.5"></i>
        <span>Tambah Pengumuman</span>
    </x-ui.button>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <x-ui.badge variant="accent">Manajemen Konten Sekolah</x-ui.badge>
        <h1 class="text-2xl font-bold text-foreground mt-1.5">Pengumuman &amp; Info BKK</h1>
    </div>

    <x-ui.table data-motion-reveal>
        <x-slot:head>
            <tr>
                <th class="px-5 py-3 font-semibold">Judul</th>
                <th class="px-5 py-3 font-semibold">Kategori</th>
                <th class="px-5 py-3 font-semibold">Status Rilis</th>
                <th class="px-5 py-3 font-semibold">Penulis</th>
                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </x-slot:head>
        @forelse ($announcements as $item)
            <tr>
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-2">
                        <p class="font-semibold text-foreground">{{ $item->title }}</p>
                        @if ($item->is_pinned)
                            <x-ui.badge variant="accent" class="text-[10px] px-2">Pinned</x-ui.badge>
                        @endif
                    </div>
                    <p class="text-muted-foreground mt-0.5 line-clamp-1">{{ $item->summary }}</p>
                </td>
                <td class="px-5 py-3.5">
                    <x-ui.badge variant="secondary">{{ $item->category->label() }}</x-ui.badge>
                </td>
                <td class="px-5 py-3.5 text-muted-foreground">
                    @if ($item->isPublished())
                        <span class="text-foreground font-semibold">Terbit</span>
                        <span class="block text-[11px]">{{ $item->published_at?->format('d M Y H:i') }}</span>
                    @elseif ($item->published_at)
                        <span>Terjadwal ({{ $item->published_at->format('d M Y H:i') }})</span>
                    @else
                        <span>Draft</span>
                    @endif
                </td>
                <td class="px-5 py-3.5 text-muted-foreground">{{ $item->author?->name ?? 'Tata Usaha' }}</td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-ui.button :href="route('admin.announcements.edit', $item)" variant="outline" size="sm">
                            <i data-lucide="pencil" class="h-3 w-3"></i>
                            <span>Edit</span>
                        </x-ui.button>

                        <x-ui.dialog
                            id="delete-announcement-{{ $item->id }}"
                            title="Hapus Pengumuman?"
                            description="Tindakan ini akan menghapus pengumuman secara permanen dari arsip publik."
                        >
                            <x-slot:trigger>
                                <x-ui.button type="button" variant="outline" size="sm" class="text-destructive hover:border-destructive hover:text-destructive">
                                    <i data-lucide="trash-2" class="h-3 w-3"></i>
                                    <span>Hapus</span>
                                </x-ui.button>
                            </x-slot:trigger>

                            <p class="text-xs text-muted-foreground">
                                Pengumuman: <strong class="text-foreground">{{ $item->title }}</strong>
                            </p>

                            <x-slot:footer>
                                <x-ui.button type="button" variant="outline" size="md" @click="open = false">
                                    Batal
                                </x-ui.button>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" variant="destructive" size="md">
                                        Ya, Hapus
                                    </x-ui.button>
                                </form>
                            </x-slot:footer>
                        </x-ui.dialog>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-5 py-8 text-center text-muted-foreground">Belum ada pengumuman sekolah.</td>
            </tr>
        @endforelse
    </x-ui.table>

    <div>
        {{ $announcements->links() }}
    </div>
</div>
@endsection

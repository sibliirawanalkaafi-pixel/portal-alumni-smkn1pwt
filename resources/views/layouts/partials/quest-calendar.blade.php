@php
    $today = now();
    $weekStart = $today->copy()->startOfWeek(\Carbon\CarbonInterface::MONDAY);
    $dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    $monthNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $monthLabel = ($monthNames[(int) $today->format('n')] ?? $today->format('F')).' '.$today->format('Y');
@endphp

<x-ui.card variant="default" padding="md" class="space-y-4 h-full flex flex-col justify-between">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#1c1b18] flex items-center gap-1.5">
                <i data-lucide="calendar" class="h-4 w-4 text-[#78716c]"></i>
                <span>{{ $monthLabel }}</span>
            </h2>
            <a href="{{ route('public.pengumuman.index') }}" class="text-[11px] font-semibold text-[#78716c] hover:text-[#1c1b18] transition">
                Agenda
            </a>
        </div>

        <div class="grid grid-cols-7 gap-1 text-center">
            @for ($i = 0; $i < 7; $i++)
                @php
                    $date = $weekStart->copy()->addDays($i);
                    $isToday = $date->isSameDay($today);
                @endphp
                <div class="py-1.5 rounded-xl flex flex-col items-center gap-1 {{ $isToday ? 'bg-[#f4f1ea]' : '' }}">
                    <span class="text-[10px] font-medium text-[#78716c]">{{ $dayNames[$i] }}</span>
                    <span class="h-7 w-7 rounded-full flex items-center justify-center text-xs font-bold {{ $isToday ? 'bg-[#f5c438] text-[#1c1b18]' : 'text-[#1c1b18]' }}">
                        {{ $date->format('j') }}
                    </span>
                </div>
            @endfor
        </div>
    </div>

    <div class="pt-3 border-t border-[#e7e2d8] space-y-2">
        @forelse ($announcements->take(2) as $agenda)
            <a href="{{ route('public.pengumuman.show', $agenda->slug) }}"
                class="block rounded-xl bg-[#f4f1ea] hover:bg-[#e7e2d8]/60 px-3 py-2 transition">
                <div class="flex items-center justify-between gap-2 text-[10px] font-semibold text-[#78716c]">
                    <span>{{ $agenda->category->label() }}</span>
                    <span>{{ $agenda->published_at?->format('d M') }}</span>
                </div>
                <p class="text-xs font-semibold text-[#1c1b18] truncate mt-0.5">{{ $agenda->title }}</p>
            </a>
        @empty
            <p class="text-xs text-[#78716c]">Belum ada agenda pengumuman terbaru.</p>
        @endforelse
    </div>
</x-ui.card>

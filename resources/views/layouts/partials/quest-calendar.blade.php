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

<div class="bg-white border border-slate-300 p-6 h-full flex flex-col justify-between gap-4">
    <div class="space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h2 class="text-sm font-bold text-[#0f172a] flex items-center gap-2">
                <i data-lucide="calendar" class="h-4 w-4 text-[#0084f4]"></i>
                <span>{{ $monthLabel }}</span>
            </h2>
            <a href="{{ route('public.pengumuman.index') }}" class="text-[11px] font-semibold text-[#0084f4] hover:underline">
                Agenda
            </a>
        </div>

        <div class="grid grid-cols-7 border border-slate-200 divide-x divide-slate-200 text-center">
            @for ($i = 0; $i < 7; $i++)
                @php
                    $date = $weekStart->copy()->addDays($i);
                    $isToday = $date->isSameDay($today);
                @endphp
                <div class="py-2 flex flex-col items-center gap-1 {{ $isToday ? 'bg-[#0f172a] text-white' : 'bg-white' }}">
                    <span class="text-[10px] font-medium {{ $isToday ? 'text-white/75' : 'text-[#64748b]' }}">{{ $dayNames[$i] }}</span>
                    <span class="text-xs font-bold tabular-nums {{ $isToday ? 'text-white' : 'text-[#0f172a]' }}">
                        {{ $date->format('j') }}
                    </span>
                </div>
            @endfor
        </div>
    </div>

    <div class="border-t border-slate-200 pt-3 divide-y divide-slate-200">
        @forelse ($announcements->take(2) as $agenda)
            <a href="{{ route('public.pengumuman.show', $agenda->slug) }}"
                class="block py-2.5 first:pt-0 last:pb-0 hover:text-[#0084f4] transition group">
                <div class="flex items-center justify-between gap-2 text-[10px] font-semibold text-[#64748b]">
                    <span class="text-[#0084f4]">{{ $agenda->category->label() }}</span>
                    <span>{{ $agenda->published_at?->format('d M') }}</span>
                </div>
                <p class="text-xs font-semibold text-[#0f172a] group-hover:text-[#0084f4] truncate mt-0.5">{{ $agenda->title }}</p>
            </a>
        @empty
            <p class="text-xs text-[#64748b]">Belum ada agenda pengumuman terbaru.</p>
        @endforelse
    </div>
</div>

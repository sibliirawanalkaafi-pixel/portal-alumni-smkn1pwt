@extends('layouts.app')

@section('title', $work['title'].' — Karya '.$work['owner_name'])

@section('meta')
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="description" content="{{ str($work['outcome_summary'])->limit(155)->value() }}">
    @if (! empty($work['keywords']))
        <meta name="keywords" content="{{ implode(', ', $work['keywords']) }}">
    @endif
    <link rel="canonical" href="{{ route('public.karya.show', $work['slug']) }}">
@endsection

@section('jsonld')
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endsection

@section('content')
<div class="w-full bg-white border-b border-slate-300">
    <div class="max-w-[1360px] mx-auto border-x border-slate-300">
        <nav aria-label="Breadcrumb" class="px-6 sm:px-10 py-4 border-b border-slate-300 bg-[#fafbfc] text-xs text-[#64748b] flex flex-wrap gap-1.5">
            <a href="{{ url('/') }}" class="hover:text-[#0084f4] transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('public.karya.index') }}" class="hover:text-[#0084f4] transition">Karya</a>
            <span>/</span>
            <a href="{{ route('public.jurusan.show', $work['major_slug']) }}" class="hover:text-[#0084f4] transition">{{ $work['major_name'] }}</a>
            <span>/</span>
            <span class="text-[#0f172a] font-semibold">{{ $work['title'] }}</span>
        </nav>

        <div aria-hidden="true" class="grid grid-cols-6 h-1.5 w-full">
            <span class="bg-slate-300"></span>
            <span class="bg-[#0084f4]"></span>
            <span class="bg-pink-400"></span>
            <span class="bg-violet-400"></span>
            <span class="bg-[#16a34a]"></span>
            <span class="bg-amber-400"></span>
        </div>

        <header class="px-6 sm:px-10 py-8 border-b border-slate-300 bg-[#fafbfc] space-y-4">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <x-ui.badge variant="default">{{ $work['category_label'] }}</x-ui.badge>
                @if ($work['period_label'])
                    <span class="text-[#64748b] font-semibold">{{ $work['period_label'] }}</span>
                @endif
                @if ($work['published_at_label'])
                    <span class="text-[#64748b]">&middot; Diterbitkan {{ $work['published_at_label'] }}</span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-4xl font-bold text-[#0f172a] tracking-tight leading-tight max-w-4xl">
                {{ $work['title'] }}
            </h1>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-slate-200 text-xs text-[#64748b]">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="eye" class="h-3.5 w-3.5 text-[#0084f4]"></i>
                        <strong class="text-[#0f172a]">{{ number_format($work['views_count']) }}</strong> dilihat
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="heart" class="h-3.5 w-3.5 text-rose-500"></i>
                        <strong class="text-[#0f172a]" id="header-likes-count">{{ number_format($work['likes_count']) }}</strong> suka
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="message-square" class="h-3.5 w-3.5 text-[#16a34a]"></i>
                        <strong class="text-[#0f172a]">{{ number_format($work['comments_count']) }}</strong> komentar
                    </span>
                </div>

                <div
                    x-data="{
                        liked: {{ $work['liked_by_visitor'] ? 'true' : 'false' }},
                        likesCount: {{ (int) $work['likes_count'] }},
                        copied: false,
                        loading: false,
                        async toggleLike() {
                            if (this.loading) return;
                            this.loading = true;
                            try {
                                const res = await fetch('{{ route('public.karya.like', $work['slug']) }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json',
                                    },
                                });
                                if (res.ok) {
                                    const data = await res.json();
                                    this.liked = data.liked;
                                    this.likesCount = data.likes_count;
                                    const hdr = document.getElementById('header-likes-count');
                                    if (hdr) hdr.textContent = new Intl.NumberFormat().format(data.likes_count);
                                }
                            } finally {
                                this.loading = false;
                            }
                        },
                        async shareWork() {
                            const url = window.location.href;
                            if (navigator.share) {
                                try {
                                    await navigator.share({ title: @js($work['title']), url });
                                    return;
                                } catch (e) {}
                            }
                            if (navigator.clipboard) {
                                await navigator.clipboard.writeText(url);
                                this.copied = true;
                                setTimeout(() => this.copied = false, 2000);
                            }
                        }
                    }"
                    class="flex flex-wrap items-center gap-2"
                >
                    <button type="button" @click="toggleLike()"
                        :class="liked ? 'border-rose-300 bg-rose-50 text-rose-600' : 'border-slate-300 bg-white text-[#0f172a] hover:border-[#0084f4] hover:text-[#0084f4]'"
                        class="inline-flex items-center gap-1.5 border px-3.5 py-2 text-xs font-semibold transition cursor-pointer">
                        <i data-lucide="heart" class="h-3.5 w-3.5"></i>
                        <span x-text="liked ? 'Disukai (' + likesCount + ')' : 'Sukai (' + likesCount + ')'"></span>
                    </button>

                    <a href="#komentar"
                        class="inline-flex items-center gap-1.5 border border-slate-300 bg-white hover:border-[#0084f4] hover:text-[#0084f4] text-[#0f172a] px-3.5 py-2 text-xs font-semibold transition">
                        <i data-lucide="message-square" class="h-3.5 w-3.5"></i>
                        <span>Komentar</span>
                    </a>

                    <button type="button" @click="shareWork()"
                        class="inline-flex items-center gap-1.5 border border-slate-300 bg-white hover:border-[#0084f4] hover:text-[#0084f4] text-[#0f172a] px-3.5 py-2 text-xs font-semibold transition cursor-pointer">
                        <i data-lucide="share-2" class="h-3.5 w-3.5"></i>
                        <span x-text="copied ? 'Tautan Disalin!' : 'Bagikan'"></span>
                    </button>
                </div>
            </div>
        </header>

        <div data-motion-reveal class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
            <article class="lg:col-span-8 p-8 sm:p-10 space-y-8">
                @if ($work['cover_image_url'])
                    <figure class="border border-slate-300 bg-[#f2f6fb]">
                        <img src="{{ $work['cover_image_url'] }}" alt="{{ $work['title'] }}" class="w-full max-h-[420px] object-cover">
                    </figure>
                @endif

                <div class="divide-y divide-slate-200 text-sm leading-relaxed">
                    <div class="pb-6 space-y-2">
                        <h2 class="text-base font-bold text-[#0f172a]">Latar Belakang Masalah</h2>
                        <p class="text-[#475569] text-justify">{{ $work['problem_statement'] }}</p>
                    </div>
                    <div class="py-6 space-y-2">
                        <h2 class="text-base font-bold text-[#0f172a]">Proses Pengerjaan &amp; Peran</h2>
                        <p class="text-[#475569] text-justify">{{ $work['process_and_role'] }}</p>
                    </div>
                    <div class="pt-6 space-y-2">
                        <h2 class="text-base font-bold text-[#0f172a]">Hasil &amp; Dampak</h2>
                        <p class="text-[#475569] text-justify">{{ $work['outcome_summary'] }}</p>
                    </div>
                </div>

                @if (! empty($work['keywords']))
                    <div class="pt-6 border-t border-slate-300 space-y-2.5">
                        <div class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#64748b]">
                            <i data-lucide="tag" class="h-3.5 w-3.5"></i>
                            <span>Kata Kunci Topik</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($work['keywords'] as $keyword)
                                <a href="{{ route('public.karya.index', ['q' => $keyword]) }}"
                                    class="px-3 py-1 border border-slate-300 bg-[#fafbfc] hover:border-[#0084f4] hover:text-[#0084f4] text-xs font-medium text-[#0f172a] transition">
                                    #{{ $keyword }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <section id="komentar" class="pt-8 border-t border-slate-300 space-y-6">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">Diskusi &amp; Apresiasi</span>
                            <h2 class="text-xl font-bold text-[#0f172a]">Komentar ({{ count($comments) }})</h2>
                        </div>
                    </div>

                    @if (session('comment_status'))
                        <x-ui.alert variant="success">{{ session('comment_status') }}</x-ui.alert>
                    @endif

                    <form method="POST" action="{{ route('public.karya.comment', $work['slug']) }}" class="border border-slate-300 bg-[#fafbfc] p-5 space-y-4">
                        @csrf
                        @guest
                            <div class="space-y-1.5">
                                <x-ui.label for="author_name">Nama Anda</x-ui.label>
                                <x-ui.input id="author_name" name="author_name" type="text" value="{{ old('author_name') }}" placeholder="Contoh: Rina — HRD / Alumni" class="rounded-none! bg-white! border-slate-300!" required />
                                @error('author_name') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        @else
                            <p class="text-xs text-[#64748b]">
                                Berkomentar sebagai <strong class="text-[#0f172a]">{{ auth()->user()->name }}</strong>
                            </p>
                        @endguest

                        <div class="space-y-1.5">
                            <x-ui.label for="body">Tulis Komentar atau Masukan</x-ui.label>
                            <x-ui.textarea id="body" name="body" rows="3" placeholder="Berikan tanggapan konstruktif atau pertanyaan terkait karya ini..." class="rounded-none! bg-white! border-slate-300!" required>{{ old('body') }}</x-ui.textarea>
                            @error('body') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" data-motion-press
                                class="inline-flex items-center gap-2 bg-[#0f172a] hover:bg-[#0084f4] text-white px-5 py-2.5 text-xs font-semibold transition cursor-pointer">
                                <i data-lucide="message-square" class="h-3.5 w-3.5"></i>
                                <span>Kirim Komentar</span>
                            </button>
                        </div>
                    </form>

                    <div class="border border-slate-300 divide-y divide-slate-200 bg-white">
                        @forelse ($comments as $comment)
                            <div class="p-5 space-y-1.5">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-[#0f172a]">{{ $comment['author_name'] }}</span>
                                        <x-ui.badge variant="secondary">{{ $comment['author_role'] }}</x-ui.badge>
                                    </div>
                                    <span class="text-[#64748b]">{{ $comment['created_at_human'] }}</span>
                                </div>
                                <p class="text-sm text-[#334155] leading-relaxed">{{ $comment['body'] }}</p>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-[#64748b]">
                                Belum ada komentar. Jadilah yang pertama memberikan apresiasi untuk karya ini.
                            </div>
                        @endforelse
                    </div>
                </section>
            </article>

            <aside class="lg:col-span-4 p-8 sm:p-10 bg-[#fafbfc] space-y-6">
                <div class="border border-slate-300 bg-white p-5 space-y-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">Pembuat Karya</p>
                    <div class="flex items-center gap-3.5">
                        @if ($work['owner_avatar_url'])
                            <img src="{{ $work['owner_avatar_url'] }}" alt="{{ $work['owner_name'] }}" class="h-12 w-12 object-cover border border-slate-300 shrink-0">
                        @else
                            <div class="h-12 w-12 border border-slate-300 bg-[#f2f6fb] text-[#0084f4] font-bold text-sm flex items-center justify-center shrink-0">
                                {{ str($work['owner_name'])->substr(0, 2)->upper() }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <a href="{{ route('public.alumni.show', $work['owner_slug']) }}" class="block font-bold text-sm text-[#0f172a] hover:text-[#0084f4] truncate transition">
                                {{ $work['owner_name'] }}
                            </a>
                            <p class="text-xs text-[#64748b] truncate">{{ $work['major_code'] }} &middot; Angkatan {{ $work['cohort_year'] }}</p>
                        </div>
                    </div>
                    @if ($work['owner_headline'])
                        <p class="text-xs text-[#334155] leading-relaxed">{{ $work['owner_headline'] }}</p>
                    @endif
                    <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-xs">
                        <span class="text-[#64748b]">{{ $work['owner_career_label'] }}@if($work['owner_company']) &middot; {{ $work['owner_company'] }} @endif</span>
                    </div>
                    <a href="{{ route('public.alumni.show', $work['owner_slug']) }}"
                        class="w-full inline-flex items-center justify-center gap-1.5 border border-slate-300 bg-[#fafbfc] hover:border-[#0084f4] hover:text-[#0084f4] text-[#0f172a] px-4 py-2 text-xs font-semibold transition">
                        <span>Lihat Profil Pembuat</span>
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>

                @if ($work['organization_name'])
                    <div class="border border-slate-300 bg-white p-5 space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Mitra / Lokasi Pelaksanaan</p>
                        <p class="text-sm font-semibold text-[#0f172a]">{{ $work['organization_name'] }}</p>
                    </div>
                @endif

                @if ($work['teacher_endorsement_note'])
                    <div class="border border-slate-300 bg-white p-5 space-y-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#16a34a]">Catatan Endorsement Guru</p>
                        <p class="text-sm text-[#334155] leading-relaxed">{{ $work['teacher_endorsement_note'] }}</p>
                    </div>
                @endif

                @if ($work['skills'] !== [])
                    <div class="space-y-2.5">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Teknologi &amp; Keahlian</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($work['skills'] as $skill)
                                <a href="{{ route('public.keahlian.show', $skill['slug']) }}"
                                    class="px-2.5 py-1 rounded-xs border border-slate-300 bg-white hover:border-[#0084f4] hover:text-[#0084f4] text-xs font-semibold text-[#0f172a] transition">
                                    {{ $skill['name'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (! empty($relatedWorks))
                    <div class="space-y-3 pt-2 border-t border-slate-300">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Rekomendasi Karya</h2>
                            <a href="{{ route('public.karya.index') }}" class="text-[11px] font-semibold text-[#0084f4] hover:underline">
                                Semua
                            </a>
                        </div>
                        <div class="border border-slate-300 bg-white divide-y divide-slate-200">
                            @foreach ($relatedWorks as $related)
                                <a href="{{ route('public.karya.show', $related['slug']) }}" class="group flex gap-3 p-3.5 hover:bg-[#f2f6fb] transition">
                                    @if (! empty($related['cover_image_url']))
                                        <img src="{{ $related['cover_image_url'] }}" alt="{{ $related['title'] }}" class="h-14 w-20 object-cover border border-slate-300 shrink-0">
                                    @else
                                        <div class="h-14 w-20 border border-slate-300 bg-[#fafbfc] text-[10px] font-bold text-[#0084f4] flex items-center justify-center shrink-0">
                                            {{ $related['major_code'] }}
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <p class="text-xs font-bold text-[#0f172a] group-hover:text-[#0084f4] line-clamp-2 leading-snug transition">
                                            {{ $related['title'] }}
                                        </p>
                                        <p class="text-[11px] text-[#64748b] truncate">
                                            {{ $related['owner_name'] }} &middot; {{ $related['major_code'] }}
                                        </p>
                                        <div class="flex items-center gap-2.5 text-[10px] text-[#64748b]">
                                            <span class="inline-flex items-center gap-1">
                                                <i data-lucide="eye" class="h-3 w-3"></i>
                                                {{ number_format($related['views_count'] ?? 0) }}
                                            </span>
                                            <span class="inline-flex items-center gap-1">
                                                <i data-lucide="heart" class="h-3 w-3"></i>
                                                {{ number_format($related['likes_count'] ?? 0) }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>

        @if (! empty($relatedWorks))
            <section class="border-t border-slate-300">
                <div class="px-6 sm:px-10 py-6 bg-[#fafbfc] border-b border-slate-300 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">Rekomendasi Bacaan</span>
                        <h2 class="text-xl font-bold text-[#0f172a]">Rekomendasi Karya Lainnya</h2>
                    </div>
                    <a href="{{ route('public.karya.index') }}" class="text-xs font-semibold text-[#0084f4] hover:underline">
                        Jelajahi Semua Karya &rarr;
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 bg-slate-300 gap-px">
                    @foreach ($relatedWorks as $related)
                        @include('public.partials.work-card', ['work' => $related])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection

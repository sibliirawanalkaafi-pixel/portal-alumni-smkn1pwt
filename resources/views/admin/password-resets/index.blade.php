@extends('layouts.dashboard')

@section('title', 'Permintaan Reset Kata Sandi — Admin TU')

@section('meta')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('dashboard_tabs')
    @include('admin.partials.nav')
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <x-ui.badge variant="default">Layanan Akun TU</x-ui.badge>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#0f172a] mt-1.5">Permintaan Reset Kata Sandi</h1>
            <p class="text-sm text-[#64748b] mt-1">Siswa, alumni, atau guru yang lupa kata sandi mengajukan permintaan ke Tata Usaha untuk dibuatkan kata sandi sementara.</p>
        </div>
        <div class="border border-slate-300 bg-white px-5 py-2.5 text-xs">
            <span class="text-[#64748b]">Menunggu Tindakan:</span>
            <strong class="text-base text-[#0084f4] ml-1">{{ $pendingCount }}</strong>
        </div>
    </div>

    @if (session('temp_password_info'))
        @php $info = session('temp_password_info'); @endphp
        <div class="border-2 border-[#0084f4] bg-[#f2f6fb] p-5 space-y-2 text-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">Kata Sandi Sementara Berhasil Dibuat (Catat &amp; Berikan ke Pemohon)</p>
            <p class="text-[#0f172a]">
                Akun: <strong>{{ $info['name'] }}</strong> ({{ $info['identifier'] }}) &mdash;
                Kata Sandi Baru: <code class="px-2 py-0.5 bg-white border border-slate-300 font-bold text-[#0f172a]">{{ $info['password'] }}</code>
            </p>
        </div>
    @endif

    <div class="border border-slate-300 bg-white overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead class="bg-[#fafbfc] border-b border-slate-300 text-[#64748b] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 font-bold">Pemohon &amp; Identitas</th>
                    <th class="px-4 py-3 font-bold">Keterangan</th>
                    <th class="px-4 py-3 font-bold">Status</th>
                    <th class="px-4 py-3 font-bold text-right">Tindakan TU</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($requests as $req)
                    <tr class="hover:bg-[#fafbfc]">
                        <td class="px-4 py-3.5">
                            <p class="font-bold text-sm text-[#0f172a]">{{ $req->requester_name }}</p>
                            <p class="text-[#64748b]">NISN/Email: <strong class="text-[#0f172a]">{{ $req->identifier }}</strong></p>
                            <p class="text-[11px] text-[#64748b]">Diajukan {{ $req->created_at?->diffForHumans() }}</p>
                        </td>
                        <td class="px-4 py-3.5 max-w-xs text-[#475569]">
                            <p>{{ $req->reason ?: 'Lupa kata sandi akun portal.' }}</p>
                            @if ($req->admin_note)
                                <p class="text-[11px] text-[#0084f4] mt-1">Catatan TU: {{ $req->admin_note }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            @if ($req->status === 'pending')
                                <x-ui.badge variant="secondary">Menunggu TU</x-ui.badge>
                            @elseif ($req->status === 'resolved')
                                <x-ui.badge variant="default">Selesai Direset</x-ui.badge>
                            @else
                                <x-ui.badge variant="destructive">Ditolak</x-ui.badge>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if ($req->status === 'pending')
                                <div class="inline-flex flex-wrap justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.password-resets.resolve', $req) }}" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        <input type="text" name="new_password" placeholder="Opsional: isi sandi baru"
                                            class="w-40 border border-slate-300 bg-[#fafbfc] px-2.5 py-1.5 text-xs focus:bg-white focus:border-[#0084f4] focus:outline-none">
                                        <button type="submit" class="bg-[#0f172a] hover:bg-[#0084f4] text-white px-3 py-1.5 font-semibold transition cursor-pointer">
                                            Reset Sandi
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.password-resets.reject', $req) }}">
                                        @csrf
                                        <button type="submit" class="border border-rose-300 text-rose-600 hover:bg-rose-600 hover:text-white px-3 py-1.5 font-semibold transition cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-[#64748b]">Ditangani oleh {{ $req->resolver?->name ?? 'Admin TU' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-[#64748b]">Belum ada permintaan reset kata sandi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($requests->hasPages())
        <div>{{ $requests->links() }}</div>
    @endif
</div>
@endsection

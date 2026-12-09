@extends('errors.minimal')

@section('code', '419')
@section('title', 'Sesi Halaman Kedaluwarsa')
@section('message', 'Token keamanan formulir telah kedaluwarsa karena halaman terlalu lama terbuka. Silakan muat ulang halaman dan kirim ulang formulir Anda.')

@section('extra_action')
<button type="button" onclick="window.location.reload()"
    class="bg-[#0084f4] hover:bg-[#0267c1] text-white px-5 py-3 text-xs sm:text-sm font-semibold transition cursor-pointer">
    Muat Ulang Halaman
</button>
@endsection

@section('illustration')
<svg viewBox="0 0 260 150" class="w-60 h-36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <circle cx="130" cy="75" r="46" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
    <path d="M130 46V76L152 88" stroke="#0084f4" stroke-width="4" stroke-linecap="square"/>
    <circle cx="176" cy="40" r="14" fill="#f59e0b"/>
    <path d="M176 34V42M176 46V47" stroke="#ffffff" stroke-width="2.5" stroke-linecap="square"/>
</svg>
@endsection

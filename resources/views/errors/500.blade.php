@extends('errors.minimal')

@section('code', '500')
@section('title', 'Kesalahan Server Internal')
@section('message', 'Terjadi gangguan tak terduga pada sistem kami saat memproses permintaan Anda. Tim teknis Tata Usaha telah mencatat kejadian ini; silakan coba beberapa saat lagi.')

@section('extra_action')
<button type="button" onclick="window.location.reload()"
    class="bg-[#0084f4] hover:bg-[#0267c1] text-white px-5 py-3 text-xs sm:text-sm font-semibold transition cursor-pointer">
    Coba Muat Ulang
</button>
@endsection

@section('illustration')
<svg viewBox="0 0 260 150" class="w-60 h-36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="52" y="28" width="156" height="38" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
    <rect x="52" y="82" width="156" height="38" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
    <circle cx="74" cy="47" r="5" fill="#e11d48"/>
    <circle cx="74" cy="101" r="5" fill="#0084f4"/>
    <path d="M92 47H188M92 101H188" stroke="#cbd5e1" stroke-width="3"/>
</svg>
@endsection

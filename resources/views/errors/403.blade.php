@extends('errors.minimal')

@section('code', '403')
@section('title', 'Akses Dibatasi')
@section('message', 'Anda tidak memiliki izin untuk membuka halaman atau sumber daya ini. Pastikan Anda masuk menggunakan akun dengan peran yang sesuai atau hubungi Tata Usaha sekolah.')

@section('illustration')
<svg viewBox="0 0 260 150" class="w-60 h-36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="44" y="24" width="172" height="102" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5"/>
    <path d="M130 34L174 50V78C174 102 155 118 130 126C105 118 86 102 86 78V50L130 34Z" fill="#0f172a"/>
    <rect x="116" y="72" width="28" height="22" fill="#ffffff"/>
    <path d="M122 72V64C122 59.6 125.6 56 130 56C134.4 56 138 59.6 138 64V72" stroke="#ffffff" stroke-width="3"/>
    <circle cx="130" cy="83" r="3" fill="#e11d48"/>
</svg>
@endsection

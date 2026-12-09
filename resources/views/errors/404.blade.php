@extends('errors.minimal')

@section('code', '404')
@section('title', 'Halaman Tidak Ditemukan')
@section('message', 'Tautan yang Anda buka tidak tersedia, sudah dipindahkan, atau profil/karya tersebut disetel ke mode privat oleh pemiliknya sesuai kebijakan privasi UU PDP.')

@section('illustration')
<svg viewBox="0 0 260 150" class="w-60 h-36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="34" y="26" width="192" height="98" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
    <path d="M34 48H226" stroke="#cbd5e1" stroke-width="1.5"/>
    <circle cx="48" cy="37" r="3" fill="#e11d48"/>
    <circle cx="60" cy="37" r="3" fill="#f59e0b"/>
    <circle cx="72" cy="37" r="3" fill="#16a34a"/>
    <text x="130" y="96" text-anchor="middle" fill="#0084f4" font-size="38" font-weight="800" font-family="sans-serif">404</text>
</svg>
@endsection

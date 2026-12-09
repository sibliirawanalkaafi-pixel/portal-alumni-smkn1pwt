@extends('errors.minimal')

@section('code', '429')
@section('title', 'Terlalu Banyak Permintaan')
@section('message', 'Sistem membatasi sementara permintaan dari alamat IP Anda untuk menjaga keamanan gerbang kelulusan dan verifikasi. Silakan tunggu beberapa menit sebelum mencoba kembali.')

@section('illustration')
<svg viewBox="0 0 260 150" class="w-60 h-36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="44" y="34" width="172" height="82" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
    <rect x="60" y="54" width="140" height="14" fill="#f2f6fb" stroke="#cbd5e1" stroke-width="1.5"/>
    <rect x="60" y="54" width="112" height="14" fill="#f59e0b"/>
    <path d="M60 88H148" stroke="#64748b" stroke-width="3"/>
</svg>
@endsection

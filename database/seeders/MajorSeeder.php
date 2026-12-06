<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    public function run(): void
    {
        $majors = [
            [
                'code' => 'RPL',
                'name' => 'Rekayasa Perangkat Lunak',
                'slug' => 'rekayasa-perangkat-lunak',
                'description' => 'Kompetensi keahlian pengembangan aplikasi web, mobile, basis data, dan rekayasa sistem informasi.',
                'competency_summary' => 'Pemrograman Web Fullstack, API, Basis Data Relasional, Pengujian Perangkat Lunak.',
            ],
            [
                'code' => 'TKJ',
                'name' => 'Teknik Komputer dan Jaringan',
                'slug' => 'teknik-komputer-dan-jaringan',
                'description' => 'Kompetensi keahlian infrastruktur jaringan, administrasi server Linux, keamanan jaringan, dan cloud.',
                'competency_summary' => 'Routing & Switching MikroTik, Administrasi Server Linux, Fiber Optik, Keamanan Jaringan.',
            ],
            [
                'code' => 'DKV',
                'name' => 'Desain Komunikasi Visual',
                'slug' => 'desain-komunikasi-visual',
                'description' => 'Kompetensi keahlian desain grafis, UI/UX, fotografi komersial, dan produksi multimedia.',
                'competency_summary' => 'Branding Visual, UI/UX Prototyping, Motion Graphics, Fotografi Produk.',
            ],
            [
                'code' => 'AKL',
                'name' => 'Akuntansi dan Keuangan Lembaga',
                'slug' => 'akuntansi-dan-keuangan-lembaga',
                'description' => 'Kompetensi keahlian akuntansi keuangan, perpajakan, spreadsheet audit, dan aplikasi akuntansi.',
                'competency_summary' => 'Siklus Akuntansi Perusahaan, Perpajakan Dasar, MYOB/Accurate, Pelaporan Keuangan.',
            ],
        ];

        foreach ($majors as $major) {
            Major::updateOrCreate(['code' => $major['code']], $major);
        }
    }
}

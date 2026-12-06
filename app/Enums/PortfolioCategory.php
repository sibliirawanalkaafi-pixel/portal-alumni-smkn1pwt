<?php

namespace App\Enums;

enum PortfolioCategory: string
{
    case Project = 'project';
    case Pkl = 'pkl';
    case Ukk = 'ukk';
    case Competition = 'competition';
    case AlumniWork = 'alumni_work';

    public function label(): string
    {
        return match ($this) {
            self::Project => 'Proyek Sekolah',
            self::Pkl => 'Praktik Kerja Lapangan (PKL)',
            self::Ukk => 'Uji Kompetensi Keahlian (UKK)',
            self::Competition => 'Lomba / LKS',
            self::AlumniWork => 'Karya Mandiri Alumni',
        };
    }
}

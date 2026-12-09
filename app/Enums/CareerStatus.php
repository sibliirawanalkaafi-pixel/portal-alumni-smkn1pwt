<?php

namespace App\Enums;

enum CareerStatus: string
{
    case Studying = 'studying';
    case Working = 'working';
    case Entrepreneur = 'entrepreneur';
    case Seeking = 'seeking';
    case Unspecified = 'unspecified';

    public function label(): string
    {
        return match ($this) {
            self::Studying => 'Kuliah / Studi Lanjut',
            self::Working => 'Bekerja',
            self::Entrepreneur => 'Wirausaha',
            self::Seeking => 'Mencari Peluang',
            self::Unspecified => 'Belum Diisi',
        };
    }
}

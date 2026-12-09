<?php

namespace App\Enums;

enum AnnouncementCategory: string
{
    case Kelulusan = 'kelulusan';
    case Bkk = 'bkk';
    case Akademik = 'akademik';
    case Agenda = 'agenda';

    public function label(): string
    {
        return match ($this) {
            self::Kelulusan => 'Kelulusan & SKL',
            self::Bkk => 'Info Kerja / BKK',
            self::Akademik => 'Akademik & UKK',
            self::Agenda => 'Agenda Sekolah',
        };
    }
}

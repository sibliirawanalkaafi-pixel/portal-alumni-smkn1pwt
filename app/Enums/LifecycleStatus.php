<?php

namespace App\Enums;

enum LifecycleStatus: string
{
    case Active = 'active';
    case Graduated = 'graduated';
    case Dropped = 'dropped';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Siswa Aktif',
            self::Graduated => 'Alumni (Lulus)',
            self::Dropped => 'Non-Aktif',
        };
    }
}

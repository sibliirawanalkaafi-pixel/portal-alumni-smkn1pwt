<?php

namespace App\Enums;

enum GraduationStatus: string
{
    case Passed = 'passed';
    case Delayed = 'delayed';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Passed => 'Lulus',
            self::Delayed => 'Ditunda',
            self::Failed => 'Tidak Lulus',
        };
    }
}

<?php

namespace App\Enums;

enum ProfileVisibility: string
{
    case Public = 'public';
    case Unlisted = 'unlisted';
    case Private = 'private';

    public function label(): string
    {
        return match ($this) {
            self::Public => 'Publik (Direktori & Google)',
            self::Unlisted => 'Hanya via Tautan (Unlisted)',
            self::Private => 'Privat (Hanya Saya & Sekolah)',
        };
    }
}

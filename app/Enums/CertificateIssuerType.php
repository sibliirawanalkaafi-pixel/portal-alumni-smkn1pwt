<?php

namespace App\Enums;

enum CertificateIssuerType: string
{
    case Lsp = 'lsp';
    case Industry = 'industry';
    case School = 'school';
    case Competition = 'competition';

    public function label(): string
    {
        return match ($this) {
            self::Lsp => 'LSP / BNSP',
            self::Industry => 'Industri / PKL',
            self::School => 'Sekolah',
            self::Competition => 'Kompetisi / Lomba',
        };
    }
}

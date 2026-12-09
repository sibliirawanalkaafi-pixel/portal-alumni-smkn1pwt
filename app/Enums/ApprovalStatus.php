<?php

namespace App\Enums;

enum ApprovalStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Approved = 'approved';
    case RevisionNeeded = 'revision_needed';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Submitted => 'Menunggu Review Guru',
            self::Approved => 'Disetujui',
            self::RevisionNeeded => 'Perlu Revisi',
            self::Rejected => 'Ditolak',
        };
    }
}

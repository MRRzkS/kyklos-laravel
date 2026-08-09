<?php

namespace App\Support;

/**
 * Row lifecycle states shared by every table in the schema.
 *
 * The numeric values are fixed by the database design and must not be
 * renumbered: existing rows already carry them.
 */
final class RecordStatus
{
    public const INACTIVE = 0;
    public const ACTIVE = 1;
    public const PARTIAL = 2;
    public const DELETED = 4;

    private const LABELS = [
        self::INACTIVE => 'Nonaktif',
        self::ACTIVE => 'Aktif',
        self::PARTIAL => 'Sebagian',
        self::DELETED => 'Dihapus',
    ];

    public static function label(int $status): string
    {
        return self::LABELS[$status] ?? 'Tidak diketahui';
    }

    /** Choices offered on master data forms, where a row is simply on or off. */
    public static function masterDataChoices(): array
    {
        return [
            self::ACTIVE => self::LABELS[self::ACTIVE],
            self::INACTIVE => self::LABELS[self::INACTIVE],
        ];
    }

    /** Choices offered on transaction forms, which may also be partially fulfilled. */
    public static function documentChoices(): array
    {
        return [
            self::ACTIVE => self::LABELS[self::ACTIVE],
            self::PARTIAL => self::LABELS[self::PARTIAL],
            self::INACTIVE => self::LABELS[self::INACTIVE],
        ];
    }
}

<?php
declare(strict_types=1);

namespace Bungalows;

final class Saison
{
    public static function coefficient(string $nuit): int
    {
        $md = substr($nuit, 5);

        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        return 100;
    }

    public static function estHaute(string $nuit): bool
    {
        return self::coefficient($nuit) === 150;
    }

    public static function estNoel(string $nuit): bool
    {
        $md = substr($nuit, 5);
        return $md >= '12-24' || $md <= '01-01';
    }
}
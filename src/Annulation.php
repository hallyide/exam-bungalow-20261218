<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    public static function pourcentage(string $arrivee, string $jour): int
    {
        $jours = Dates::ecartJours($jour, $arrivee);
        [$s0, $s30, $s70] = Saison::estHaute($arrivee) ? [28, 14, 4] : [14, 7, 2];

        if ($jours >= $s0) {
            return 0;
        }
        if ($jours >= $s30) {
            return 30;
        }
        if ($jours >= $s70) {
            return 70;
        }
        return 100;
    }
}
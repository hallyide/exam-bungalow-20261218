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

        public static function calculer(int $net, int $verse, string $arrivee, string $jour): array
        {
            $pct = self::pourcentage($arrivee, $jour);
            $penalite = intdiv($net * $pct + 50, 100);
            return [
                'pourcentage' => $pct,
                'penalite' => $penalite,
                'remboursement' => max(0, $verse - $penalite),
                'reste_du' => max(0, $penalite - $verse),
            ];
        }
}
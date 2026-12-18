<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    
    private static function coefficientWeekEnd(string $nuit): int
    {
        return in_array((int) Dates::lire($nuit)->format('N'), [5, 6], true) ? 120 : 100;
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $produit = $prixBase * Saison::coefficient($nuit) * self::coefficientWeekEnd($nuit);
        return intdiv($produit + 5000, 10000);
    }
    
    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    public static function nuitsMinimum(string $arrivee, string $depart): int
    {
        $minimum = 1;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (Saison::estNoel($nuit)) {
                return 5;
            }
            if (Saison::estHaute($nuit)) {
                $minimum = 3;
            }
        }
        return $minimum;
    }

    
    public static function erreurSejourMinimal(string $arrivee, string $depart): ?string
    {
        $minimum = self::nuitsMinimum($arrivee, $depart);
        $nuits = Dates::ecartJours($arrivee, $depart);
        return $nuits < $minimum
            ? sprintf('Séjour minimal : %d nuits pour ces dates (%d demandées).', $minimum, $nuits)
            : null;
    }
}
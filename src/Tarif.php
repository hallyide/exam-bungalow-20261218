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
}
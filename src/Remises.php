<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Remises de durée et de fidélité (R8 à R10). Montants entiers en ariary. */
final class Remises
{
    /** R8 : 15 % à partir de 14 nuits, 10 % à partir de 7 nuits. */
    public static function pourcentageDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }
        if ($nuits >= 7) {
            return 10;
        }
        return 0;
    }

    /** R10 : remise en ariary arrondie à l'entier le plus proche (0,5 vers le haut). */
    public static function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}
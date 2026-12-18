<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;


final class Devis
{
    public const TAXE_PAR_ADULTE_ET_NUIT = 2000;
    public const TAXE_NUITS_MAX = 7;
    public const ACOMPTE_POURCENT = 30;
    public const ACOMPTE_PLEIN_SI_MOINS_DE_JOURS = 7;

    public static function taxe(int $adultes, int $nuits): int
    {
        return self::TAXE_PAR_ADULTE_ET_NUIT * $adultes * min($nuits, self::TAXE_NUITS_MAX);
    }

    
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < self::ACOMPTE_PLEIN_SI_MOINS_DE_JOURS) {
            return $net;
        }
      
        $acompte = intdiv($net * self::ACOMPTE_POURCENT + 99999, 100000) * 1000;
        return min($acompte, $net);
    }
}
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

       
    public static function calculer(PDO $db, array $d, string $jour): array
    {
        $refus = fn (array $erreurs): array => [
            'erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false,
        ];

       
        $bungalow = Validation::bungalow($db, $d['id_bungalow']);
        $erreurs = Validation::controler($d, $bungalow, $jour);
        if ($erreurs) {
            return $refus($erreurs);
        }

        
        $minimal = Tarif::erreurSejourMinimal($d['arrivee'], $d['depart']);
        if ($minimal !== null) {
            $erreurs[] = $minimal;
        }
        if (!Disponibilite::estLibre($db, $d['id_bungalow'], $d['arrivee'], $d['depart'])) {
            $erreurs[] = 'Ce bungalow est occupé ou fermé sur ces dates.';
        }
        if ($erreurs) {
            return $refus($erreurs);
        }

        // Nuits, prix, sous-total
        $detail = Tarif::detailNuits((int) $bungalow['prix_base'], $d['arrivee'], $d['depart']);
        $nuits = count($detail);
        $sousTotal = (int) array_sum(array_column($detail, 1));

       
        $haute = false;
        foreach (Dates::nuits($d['arrivee'], $d['depart']) as $nuit) {
            if (Saison::estHaute($nuit)) {
                $haute = true;
                break;
            }
        }

      
        $termines = Remises::sejoursTermines($db, $d['email'], $jour);
        $remise = Remises::choisir($nuits, $termines, $haute);
        $montantRemise = Remises::montant($sousTotal, $remise['pourcentage']);

        // Net, taxe, total, acompte
        $net = $sousTotal - $montantRemise;
        $taxe = self::taxe($d['adultes'], $nuits);
        $acompte = self::acompte($net, $d['arrivee'], $jour);

        $ligneRemise = $remise['type'] === 'aucune'
            ? ['Remise', 'aucune']
            : ['Remise ' . $remise['type'] . ' (' . $remise['pourcentage'] . ' %)', $montantRemise];

        return [
            'erreurs' => [],
            'lignes' => [
                ['Nombre de nuits', (string) $nuits],   // chaîne : un entier serait affiché en « Ar »
                ['Sous-total', $sousTotal],
                $ligneRemise,
                ['Net (hors taxe)', $net],
                ['Taxe de séjour (payée sur place)', $taxe],
                ['Total', $net + $taxe],
                ['Acompte à verser en ligne', $acompte],
            ],
            'detail' => $detail,
            'reservable' => true,
            'nuits' => $nuits,
            'net' => $net,
            'taxe' => $taxe,
            'acompte' => $acompte,
        ];
    }
}
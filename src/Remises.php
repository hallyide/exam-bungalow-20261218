<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;


final class Remises
{
   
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

   
    public static function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

      
    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        $email = strtolower(trim($email));
        if ($email === '') {
            return 0;
        }
        $st = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE LOWER(TRIM(email)) = :e
               AND statut = 'CONFIRMEE'
               AND depart <= :jour"
        );
        $st->execute([':e' => $email, ':jour' => $jour]);
        return (int) $st->fetchColumn();
    }

   
    public static function pourcentageFidelite(int $sejoursTermines, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }
        if ($sejoursTermines >= 5) {
            return 8;
        }
        if ($sejoursTermines >= 2) {
            return 5;
        }
        return 0;
    }

       
    public static function choisir(int $nuits, int $sejoursTermines, bool $hauteSaison): array
    {
        $duree = self::pourcentageDuree($nuits);
        $fidelite = self::pourcentageFidelite($sejoursTermines, $hauteSaison);

        if ($duree === 0 && $fidelite === 0) {
            return ['type' => 'aucune', 'pourcentage' => 0];
        }
        if ($duree >= $fidelite) {
            return ['type' => 'longue durée', 'pourcentage' => $duree];
        }
        return ['type' => 'fidélité', 'pourcentage' => $fidelite];
    }

}
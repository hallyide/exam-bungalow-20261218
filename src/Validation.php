<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Validation
{
    public const NUITS_MAX = 30;

    /** Charge un bungalow, ou null s'il n'existe pas. */
    public static function bungalow(PDO $db, int $id): ?array
    {
        $st = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public static function controler(array $d, ?array $bungalow, string $jour): array
    {
        if ($bungalow === null) {
            return ["Ce bungalow n'existe pas."];
        }

        $erreurs = [];

        if (Dates::lire($d['arrivee']) === null) {
            $erreurs[] = "La date d'arrivée n'est pas une date valide (format AAAA-MM-JJ).";
        }
        if (Dates::lire($d['depart']) === null) {
            $erreurs[] = "La date de départ n'est pas une date valide (format AAAA-MM-JJ).";
        }
        if (Dates::lire($jour) === null) {
            $erreurs[] = "La date du jour n'est pas une date valide (format AAAA-MM-JJ).";
        }
        if ($erreurs) {
            return $erreurs;
        }

        if ($d['arrivee'] < $jour) {
            $erreurs[] = "L'arrivée est dans le passé.";
        }
        if ($d['depart'] <= $d['arrivee']) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }

        if ($d['depart'] > $d['arrivee'] && Dates::ecartJours($d['arrivee'], $d['depart']) > self::NUITS_MAX) {
            $erreurs[] = 'Un séjour dure ' . self::NUITS_MAX . ' nuits au plus.';
        }

        if ($d['adultes'] < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }

        if ($d['enfants'] < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        } elseif (self::places($d['adultes'], $d['enfants']) > (int) $bungalow['capacite']) {
            $erreurs[] = sprintf(
                'Capacité dépassée : %d places nécessaires pour %d places dans le bungalow %s.',
                self::places($d['adultes'], $d['enfants']),
                (int) $bungalow['capacite'],
                $bungalow['nom']
            );
        }

        return $erreurs;
    }

    public static function places(int $adultes, int $enfants): int
    {
        return $adultes + intdiv($enfants + 1, 2);
    }
}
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

    
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['erreurs' => ["La date du jour n'est pas une date valide."], 'message' => null];
        }

        $st = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $st->execute([':id' => $id]);
        $r = $st->fetch();

        if (!$r) {
            return ['erreurs' => ['Réservation inconnue.'], 'message' => null];
        }
        if ($r['statut'] === 'ANNULEE') {
            return ['erreurs' => ['Cette réservation est déjà annulée.'], 'message' => null];
        }
        if ($jour >= $r['depart']) {
            return ['erreurs' => ['Le séjour est terminé : annulation impossible.'], 'message' => null];
        }

        $c = self::calculer((int) $r['net'], (int) $r['verse'], $r['arrivee'], $jour);

        $up = $db->prepare(
            "UPDATE reservation
                SET statut = 'ANNULEE', penalite = :p, remboursement = :r, annulee_le = :j
                WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $up->execute([':p' => $c['penalite'], ':r' => $c['remboursement'], ':j' => $jour, ':id' => $id]);

        $fmt = fn (int $n): string => number_format($n, 0, ',', ' ') . ' Ar';
        $texte = sprintf(
            'Réservation %d annulée : pénalité %s (%d %%), remboursement %s',
            $id, $fmt($c['penalite']), $c['pourcentage'], $fmt($c['remboursement'])
        );
        if ($c['reste_du'] > 0) {
            $texte .= ', reste dû ' . $fmt($c['reste_du']);
        }
        return ['erreurs' => [], 'message' => $texte . '.'];
    }
}
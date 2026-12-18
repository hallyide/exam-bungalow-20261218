<?php

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public static function estLibre(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerId = null
    ): bool {

        // Vérifier les dates et l'identifiant
        if (
            $idBungalow < 1 ||
            Dates::lire($arrivee) === null ||
            Dates::lire($depart) === null ||
            $depart <= $arrivee
        ) {
            return false;
        }

        // Vérifier les réservations confirmées
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE id_bungalow = :b
                AND statut = 'CONFIRMEE'
                AND arrivee < :depart
                AND depart > :arrivee";

        $params = [
            ':b' => $idBungalow,
            ':depart' => $depart,
            ':arrivee' => $arrivee
        ];

        // Ignorer une réservation si nécessaire
        if ($ignorerId !== null) {
            $sql .= " AND id <> :ignore";
            $params[':ignore'] = $ignorerId;
        }

        $st = $db->prepare($sql);
        $st->execute($params);

        if ($st->fetchColumn() > 0) {
            return false;
        }

        // Vérifier les périodes de fermeture
        $sql = "SELECT COUNT(*) FROM fermeture
                WHERE id_bungalow = :b
                AND debut < :depart
                AND fin > :arrivee";

        $st = $db->prepare($sql);
        $st->execute([
            ':b' => $idBungalow,
            ':depart' => $depart,
            ':arrivee' => $arrivee
        ]);

        // Disponible si aucune fermeture ne correspond
        return $st->fetchColumn() == 0;
    }
}

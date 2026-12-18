<?php
namespace Bungalows;

use PDO;

class Disponibilite
{
   
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        //periodes de réservation confirmées
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE id_bungalow = :b
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart
                  AND depart  > :arrivee";
        $params = [':b' => $idBungalow, ':arrivee' => $arrivee, ':depart' => $depart];

        if ($ignorerId !== null) {
            $sql .= " AND id <> :ignore";
            $params[':ignore'] = $ignorerId;
        }
        $st = $db->prepare($sql);
        $st->execute($params);
        if ((int) $st->fetchColumn() > 0) {
            return false;
        }

        // périodes de fermeture 
        $st = $db->prepare(
            "SELECT COUNT(*) FROM fermeture
             WHERE id_bungalow = :b
               AND debut < :depart
               AND fin   > :arrivee"
        );
        $st->execute([':b' => $idBungalow, ':arrivee' => $arrivee, ':depart' => $depart]);

        return (int) $st->fetchColumn() === 0;
    }
}
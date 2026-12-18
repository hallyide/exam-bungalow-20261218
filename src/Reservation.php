<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;
use Bungalows\Devis;


final class Reservation
{
    
    public static function creer(PDO $db, array $d, string $jour): array
    {
        try {
            $db->exec('BEGIN IMMEDIATE');
        } catch (PDOException $e) {
            return [
                'erreurs' => ['Une autre réservation est en cours de traitement : réessayez dans un instant.'],
                'message' => null,
                'id' => null,
            ];
        }

        $termine = false;
        try {
            $devis = Devis::calculer($db, $d, $jour);
            if ($devis['erreurs']) {
                return ['erreurs' => $devis['erreurs'], 'message' => null, 'id' => null];
            }

            $st = $db->prepare(
                "INSERT INTO reservation
                   (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                    statut, net, taxe, verse, cree_le)
                 VALUES (:b, :n, :e, :a, :d, :ad, :en, 'CONFIRMEE', :net, :taxe, :verse, :cree)"
            );
            $st->execute([
                ':b' => $d['id_bungalow'],
                ':n' => $d['nom_client'],
                ':e' => strtolower(trim($d['email'])),
                ':a' => $d['arrivee'],
                ':d' => $d['depart'],
                ':ad' => $d['adultes'],
                ':en' => $d['enfants'],
                ':net' => $devis['net'],
                ':taxe' => $devis['taxe'],
                ':verse' => $devis['acompte'],
                ':cree' => $jour,
            ]);
            $id = (int) $db->lastInsertId();

            $db->exec('COMMIT');
            $termine = true;

            return [
                'erreurs' => [],
                'message' => sprintf(
                    'Réservation %d enregistrée : acompte de %s versé.',
                    $id,
                    number_format($devis['acompte'], 0, ',', ' ') . ' Ar'
                ),
                'id' => $id,
            ];
        } finally {
            
            if (!$termine) {
                $db->exec('ROLLBACK');
            }
        }
    }
}
<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

/** Enregistrement sûr d'une réservation (R15). */
final class Reservation
{
    public static function enregistrer(PDO $db, array $demande, array $devis, string $jour): array
    {
        $db->exec('BEGIN IMMEDIATE');

        try {
            $libre = Disponibilite::estLibre(
                $db,
                (int) $demande['id_bungalow'],
                $demande['arrivee'],
                $demande['depart']
            );

            if (!$libre) {
                $db->exec('ROLLBACK');
                return ['ok' => false, 'message' => 'Bungalow occupé sur ces dates.', 'id' => null];
            }

            $stmt = $db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                     statut, net, taxe, verse, cree_le)
                 VALUES
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                     'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
            );
            $stmt->execute([
                ':id_bungalow' => (int) $demande['id_bungalow'],
                ':nom_client'  => $demande['nom_client'],
                ':email'       => $demande['email'],
                ':arrivee'     => $demande['arrivee'],
                ':depart'      => $demande['depart'],
                ':adultes'     => (int) $demande['adultes'],
                ':enfants'     => (int) $demande['enfants'],
                ':net'         => $devis['net'],
                ':taxe'        => $devis['taxe'],
                ':verse'       => $devis['acompte'],
                ':cree_le'     => $jour,
            ]);

            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');

            return ['ok' => true, 'message' => 'Réservation enregistrée.', 'id' => $id];
        } catch (Throwable $e) {
            try {
                $db->exec('ROLLBACK');
            } catch (Throwable) {
                
            }
            return ['ok' => false, 'message' => 'Erreur : ' . $e->getMessage(), 'id' => null];
        }
    }
}
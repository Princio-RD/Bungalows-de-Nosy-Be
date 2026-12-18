<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;

/** Enregistrement sûr d'une réservation (R15). */
final class Reservation
{
    public static function enregistrer(PDO $db, array $demande, string $jour): array
    {
        $transactionOuverte = false;

        try {
            $db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;
            $evaluation = Devis::preparer($db, $demande, $jour);
            if ($evaluation['erreurs'] !== []) {
                return ['ok' => false, 'message' => implode(' ', $evaluation['erreurs']), 'id' => null];
            }
            $devis = $evaluation['devis'];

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
            $transactionOuverte = false;

            return ['ok' => true, 'message' => 'Réservation enregistrée.', 'id' => $id];
        } catch (PDOException $e) {
            $codeSqlite = (int) ($e->errorInfo[1] ?? 0) & 255;
            if (in_array($codeSqlite, [5, 6], true)) {
                return ['ok' => false, 'message' => 'Une autre modification est en cours. Réessayez.', 'id' => null];
            }
            throw $e;
        } finally {
            if ($transactionOuverte) {
                $db->exec('ROLLBACK');
            }
        }
    }
}

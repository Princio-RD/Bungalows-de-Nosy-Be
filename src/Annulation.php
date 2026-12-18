<?php
declare(strict_types=1);

namespace Bungalows;

use DomainException;
use PDO;

final class Annulation
{
    /** Annule une réservation et renvoie les montants à afficher. */
    public static function enregistrer(PDO $db, int $id, string $jour): array
    {
        if (str_contains($jour, "\0") || Dates::lire($jour) === null) {
            throw new DomainException("La date d’annulation doit être une date réelle au format AAAA-MM-JJ.");
        }

        $lecture = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $lecture->execute([$id]);
        $reservation = $lecture->fetch(PDO::FETCH_ASSOC);
        if ($reservation === false) {
            throw new DomainException('Réservation inconnue.');
        }
        if ($reservation['statut'] === 'ANNULEE') {
            throw new DomainException('Cette réservation est déjà annulée.');
        }
        if ($jour >= $reservation['depart']) {
            throw new DomainException('Le séjour est terminé. Son annulation est impossible.');
        }

        $montants = self::calculer($reservation['arrivee'], $jour, (int) $reservation['net'], (int) $reservation['verse']);
        $miseAJour = $db->prepare(
            "UPDATE reservation SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ?
             WHERE id = ? AND statut = 'CONFIRMEE'"
        );
        $miseAJour->execute([$montants['penalite'], $montants['remboursement'], $jour, $id]);
        if ($miseAJour->rowCount() === 0) {
            throw new DomainException('La réservation a changé. Rechargez la page avant de réessayer.');
        }

        return $montants;
    }

    /** Calcule les montants R13 et R14 pour des dates déjà validées. */
    public static function calculer(string $arrivee, string $jourAnnulation, int $net, int $verse): array
    {
        $joursAvant = Dates::ecartJours($jourAnnulation, $arrivee);
        $facteurSeuil = Tarification::coefficientSaison($arrivee) === 150 ? 2 : 1;
        $taux = match (true) {
            $joursAvant >= 14 * $facteurSeuil => 0,
            $joursAvant >= 7 * $facteurSeuil => 30,
            $joursAvant >= 2 * $facteurSeuil => 70,
            default => 100,
        };
        $penalite = intdiv($net * $taux + 50, 100);

        return [
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}

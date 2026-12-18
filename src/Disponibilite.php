<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use DomainException;

final class Disponibilite
{
    public function __construct(private PDO $db) {}

    /** Cherche une arrivée pendant les 365 jours à partir de la date donnée. */
    public function prochaineArrivee(int $idBungalow, int $nuits, string $debut): ?string
    {
        if ($nuits < 1 || $nuits > 30) {
            throw new DomainException('Choisissez une durée de 1 à 30 nuits.');
        }
        if (str_contains($debut, "\0") || Dates::lire($debut) === null) {
            throw new DomainException('La date de début de recherche est invalide.');
        }
        $requete = $this->db->prepare('SELECT 1 FROM bungalow WHERE id = ?');
        $requete->execute([$idBungalow]);
        if ($requete->fetchColumn() === false) {
            throw new DomainException('Bungalow inconnu.');
        }

        $limite = Dates::ajouter($debut, 365);
        for ($arrivee = $debut; $arrivee < $limite; $arrivee = Dates::ajouter($arrivee, 1)) {
            if ($this->estLibre($idBungalow, $arrivee, Dates::ajouter($arrivee, $nuits))) {
                return $arrivee;
            }
        }

        return null;
    }

    /** Vrai si le bungalow est libre pour toutes les nuits de [arrivee, depart[. */
    public function estLibre(int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        $st = $this->db->prepare(
            "SELECT COUNT(*) FROM (
                SELECT 1 FROM reservation
                WHERE id_bungalow = ? AND statut = 'CONFIRMEE'
                  AND arrivee < ? AND depart > ?
                  AND (? IS NULL OR id <> ?)
                UNION ALL
                SELECT 1 FROM fermeture
                WHERE id_bungalow = ? AND debut < ? AND fin > ?
             ) AS conflits"
        );
        $st->execute([$idBungalow, $depart, $arrivee, $ignorerId, $ignorerId,
                      $idBungalow, $depart, $arrivee]);

        return (int) $st->fetchColumn() === 0;
    }
}

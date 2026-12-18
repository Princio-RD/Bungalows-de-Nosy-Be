<?php
declare(strict_types=1);

namespace Bungalows;

use flight\database\PdoWrapper;

final class Disponibilite
{
    public function __construct(private PdoWrapper $db) {}

    /** Vrai si le bungalow est libre pour toutes les nuits de [arrivee, depart[. */
    public function estLibre(int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        $st = $this->db->prepare(
            "SELECT 1 FROM reservation
             WHERE id_bungalow = ? AND statut = 'CONFIRMEE'
               AND arrivee < ? AND depart > ?
               AND (? IS NULL OR id <> ?)
             UNION ALL
             SELECT 1 FROM fermeture
             WHERE id_bungalow = ? AND debut < ? AND fin > ?
             LIMIT 1"
        );
        $st->execute([$idBungalow, $depart, $arrivee, $ignorerId, $ignorerId,
                      $idBungalow, $depart, $arrivee]);

        return $st->fetchColumn() === false;
    }
}
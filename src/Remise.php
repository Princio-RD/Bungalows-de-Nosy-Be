<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remise
{
    public function __construct(private PDO $db) {}

    /** R8 : remise de longue durée. */
    public function longueDuree(int $nuits): int
    {
        if ($nuits >= 14) return 15;
        if ($nuits >= 7)  return 10;
        return 0;
    }

    /** R9 : nombre de séjours terminés du client (statut CONFIRMEE, depart <= jour). */
    public function sejoursTermines(string $email, string $jour): int
    {
        $st = $this->db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND UPPER(TRIM(email)) = ?
               AND depart <= ?"
        );
        $st->execute([strtoupper(trim($email)), $jour]);
        return (int) $st->fetchColumn();
    }

    /** R9 : remise de fidélité, nulle si une nuit est en haute saison. */
    public function fidelite(int $sejoursTermines, bool $contientHauteSaison): int
    {
        if ($contientHauteSaison) return 0;
        if ($sejoursTermines >= 5) return 8;
        if ($sejoursTermines >= 2) return 5;
        return 0;
    }

    /**
     * R10 : la plus forte des deux. À égalité, longue durée.
     * @return array{type: string, pourcentage: int}
     */
    public function choisir(int $nuits, int $sejoursTermines, bool $contientHauteSaison): array
    {
        $ld  = $this->longueDuree($nuits);
        $fid = $this->fidelite($sejoursTermines, $contientHauteSaison);

        if ($ld >= $fid && $ld > 0) {
            return ['type' => 'longue durée', 'pourcentage' => $ld];
        }
        if ($fid > 0) {
            return ['type' => 'fidélité', 'pourcentage' => $fid];
        }
        return ['type' => 'aucune', 'pourcentage' => 0];
    }

    /** Montant en ariary, arrondi (0,5 vers le haut). */
    public function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}
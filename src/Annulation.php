<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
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

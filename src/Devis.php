<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    /** Calcule les montants pour une demande déjà validée et disponible. */
    public static function calculer(PDO $db, array $demande, string $jour, int $prixBase): array
    {
        $detail = Tarification::detailNuits($demande['arrivee'], $demande['depart'], $prixBase);
        $nuits = count($detail);
        $sousTotal = array_sum(array_column($detail, 1));
        $coefs = array_map([Tarification::class, 'coefficientSaison'], array_column($detail, 0));

        $remises = new Remise($db);
        $sejoursTermines = $remises->sejoursTermines($demande['email'], $jour);
        $remise = $remises->choisir($nuits, $sejoursTermines, in_array(150, $coefs, true));
        $montantRemise = $remises->montant($sousTotal, $remise['pourcentage']);
        $net = $sousTotal - $montantRemise;
        $taxe = Taxe::montant($demande['adultes'], $nuits);

        return [
            'detail' => $detail,
            'nuits' => $nuits,
            'sous_total' => $sousTotal,
            'remise' => $remise,
            'montant_remise' => $montantRemise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => Acompte::montant($net, $jour, $demande['arrivee']),
        ];
    }

    public static function lignes(array $devis): array
    {
        $remise = $devis['remise'];
        $libelleRemise = $remise['pourcentage'] > 0
            ? sprintf('Remise %s (%d %%)', $remise['type'], $remise['pourcentage'])
            : 'Aucune remise';

        return [
            ['Nombre de nuits', (string) $devis['nuits']],
            ['Sous-total', $devis['sous_total']],
            [$libelleRemise, $devis['montant_remise']],
            ['Net', $devis['net']],
            ['Taxe de séjour (sur place)', $devis['taxe']],
            ['Total', $devis['total']],
            ['Acompte (en ligne)', $devis['acompte']],
        ];
    }
}

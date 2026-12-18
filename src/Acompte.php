<?php
declare(strict_types=1);

namespace Bungalows;

/** Acompte en ligne (R12) : 30 % du net, arrondi au millier supérieur ; net entier si arrivée dans moins de 7 jours. */
final class Acompte
{
    public const POURCENTAGE = 30;
    public const JOURS_VENTE_COMPLETE = 7;

    /** @param int $net net du séjour (après remise, hors taxe) */
    public static function montant(int $net, string $jour, string $arrivee): int
    {
        if (Dates::ecartJours($jour, $arrivee) < self::JOURS_VENTE_COMPLETE) {
            return $net;
        }

        $acompte = intdiv($net * self::POURCENTAGE + 99_999, 100_000) * 1000;

        return min($acompte, $net);
    }
}
?>

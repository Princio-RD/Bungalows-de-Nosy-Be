<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarification
{
    /** Renvoie le pourcentage R5 pour une date de nuit déjà validée. */
    public static function coefficientSaison(string $nuit): int
    {
        $moisJour = substr($nuit, 5);

        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05'
        ) {
            return 150;
        }

        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    /** Calcule le prix R5–R6 en ariary pour une date de nuit déjà validée. */
    public static function prixNuit(string $nuit, int $prixBase): int
    {
        $jourSemaine = (int) Dates::lire($nuit)->format('N');
        $coefficientWeekend = in_array($jourSemaine, [5, 6], true) ? 120 : 100;
        $prixAvantArrondi = $prixBase * self::coefficientSaison($nuit) * $coefficientWeekend;

        return intdiv($prixAvantArrondi + 5000, 10000);
    }

    /** Renvoie les paires [date, prix en ariary] pour un séjour déjà validé. */
    public static function detailNuits(string $arrivee, string $depart, int $prixBase): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($nuit, $prixBase)];
        }

        return $detail;
    }

    /** Renvoie le minimum R7 pour un intervalle de séjour déjà validé. */
    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = 1;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5);
            if ($moisJour >= '12-24' || $moisJour === '01-01') {
                return 5;
            }
            if (self::coefficientSaison($nuit) === 150) {
                $minimum = 3;
            }
        }

        return $minimum;
    }
}

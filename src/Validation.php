<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    /** R1 : renvoie une liste vide si les dates sont valides, sinon un seul refus. */
    public static function verifierDates(string $arrivee, string $depart, string $jour): array
    {
        foreach (['du jour' => $jour, "d'arrivée" => $arrivee, 'de départ' => $depart] as $champ => $date) {
            if (str_contains($date, "\0") || Dates::lire($date) === null) {
                return ["Date $champ invalide. Utilisez une date réelle au format AAAA-MM-JJ."];
            }
        }

        if ($arrivee < $jour) {
            return ["La date d'arrivée ne peut pas être dans le passé."];
        }

        if ($depart <= $arrivee) {
            return ["Le départ doit être strictement après l'arrivée."];
        }

        return [];
    }

    /** R3 : deux enfants partagent une place, un enfant seul occupe une place. */
    public static function verifierCapacite(int $adultes, int $enfants, int $capacite): array
    {
        if ($enfants < 0) {
            return ["Le nombre d'enfants ne peut pas être négatif."];
        }

        $places = $adultes + intdiv($enfants + 1, 2);
        if ($places > $capacite) {
            return ["Capacité dépassée. Places nécessaires : $places. Places disponibles : $capacite."];
        }

        return [];
    }

    /** R4 : les deux motifs de refus peuvent se cumuler. */
    public static function verifierDureeEtAdultes(int $nuits, int $adultes): array
    {
        $erreurs = [];
        if ($nuits > 30) {
            $erreurs[] = "Le séjour ne peut pas dépasser 30 nuits.";
        }
        if ($adultes < 1) {
            $erreurs[] = "Le séjour nécessite au moins un adulte.";
        }
        return $erreurs;
    }

    /** Vérifie les dates avant de calculer la durée et de cumuler les refus R4 et R3. */
    public static function verifierDemande(array $demande, string $jour, int $capacite): array
    {
        $arrivee = $demande['arrivee'];
        $depart = $demande['depart'];
        $erreurs = self::verifierDates($arrivee, $depart, $jour);
        if ($erreurs !== []) {
            return $erreurs;
        }

        $adultes = $demande['adultes'];
        return array_merge(
            self::verifierDureeEtAdultes(Dates::ecartJours($arrivee, $depart), $adultes),
            self::verifierCapacite($adultes, $demande['enfants'], $capacite)
        );
    }
}

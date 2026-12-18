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
}

<?php
declare(strict_types=1);

namespace Bungalows;

/** @var int Montant de la taxe par adulte et par nuit */
final class Taxe
{
    private const montant_adulte = 2000;
    private const nuits_max = 7;

    public static function montant(int $adultes, int $nuits): int
    {
        return self::montant_adulte * $adultes * min($nuits, self::nuits_max);
    }
}

?>
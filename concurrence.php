<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Dates;
use Bungalows\Devis;
use Bungalows\Disponibilite;
use Bungalows\Reservation;

$fichier = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($fichier === false) {
    throw new RuntimeException('Impossible de créer la base temporaire.');
}

try {
    $premier = new PDO('sqlite:' . $fichier);
    $second = new PDO('sqlite:' . $fichier);
    $second->exec('PRAGMA busy_timeout = 0');
    $premier->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $premier->exec(file_get_contents(__DIR__ . '/seed.sql'));

    $jour = '2026-12-18';
    $demande = [
        'id_bungalow' => 1,
        'nom_client' => 'Client concurrence',
        'email' => 'concurrence@exemple.mg',
        'arrivee' => '2027-04-10',
        'depart' => '2027-04-13',
        'adultes' => 2,
        'enfants' => 0,
    ];

    $insererSansControle = static function (PDO $db) use ($demande, $jour): void {
        $devis = Devis::calculer($db, $demande, $jour, 120000);
        $requete = $db->prepare(
            'INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                net, taxe, verse, cree_le) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $requete->execute([
            $demande['id_bungalow'], $demande['nom_client'], $demande['email'],
            $demande['arrivee'], $demande['depart'], $demande['adultes'], $demande['enfants'],
            $devis['net'], $devis['taxe'], $devis['acompte'], $jour,
        ]);
    };
    $compter = static fn (): int => (int) $premier->query(
        "SELECT COUNT(*) FROM reservation WHERE email = 'concurrence@exemple.mg'"
    )->fetchColumn();

    $librePremier = (new Disponibilite($premier))->estLibre(1, $demande['arrivee'], $demande['depart']);
    $libreSecond = (new Disponibilite($second))->estLibre(1, $demande['arrivee'], $demande['depart']);
    if ($librePremier && $libreSecond) {
        $insererSansControle($premier);
        $insererSansControle($second);
    }
    if ($compter() !== 2) {
        throw new RuntimeException('Le scénario sans verrou devait produire deux réservations.');
    }
    echo "Sans verrou : 2 réservations pour les mêmes nuits.\n";
    $premier->exec("DELETE FROM reservation WHERE email = 'concurrence@exemple.mg'");

    // Garder la première transaction ouverte pendant la seconde demande.
    $premier->exec('BEGIN IMMEDIATE');
    try {
        $insererSansControle($premier);
        $pendant = Reservation::enregistrer($second, $demande, $jour);
        if ($pendant['ok'] || !str_contains($pendant['message'], 'modification est en cours')) {
            throw new RuntimeException('La seconde demande devait être bloquée par le verrou.');
        }
        $premier->exec('COMMIT');
    } catch (Throwable $e) {
        $premier->exec('ROLLBACK');
        throw $e;
    }

    $apres = Reservation::enregistrer($second, $demande, $jour);
    if ($apres['ok'] || !str_contains($apres['message'], 'indisponible') || $compter() !== 1) {
        throw new RuntimeException('Le séjour devait rester indisponible après le commit.');
    }
    echo "Avec BEGIN IMMEDIATE : seconde demande bloquée pendant la transaction, refusée après le commit.\n";

    $autreDemande = $demande;
    $autreDemande['arrivee'] = Dates::ajouter($demande['depart'], 1);
    $autreDemande['depart'] = Dates::ajouter($autreDemande['arrivee'], 3);
    if (!Reservation::enregistrer($second, $autreDemande, $jour)['ok']) {
        throw new RuntimeException('Une nouvelle demande libre devait réussir après le refus.');
    }
    echo "Une demande libre aboutit ensuite sur la même connexion.\n";
} finally {
    unset($compter, $premier, $second);
    unlink($fichier);
}

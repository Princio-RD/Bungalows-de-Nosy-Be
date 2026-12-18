<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

const BUNGALOW = 1;                 // Ylang
const ARRIVEE  = '2027-04-10';
const DEPART   = '2027-04-13';
const EMAIL    = 'concurrence@exemple.mg';

$fichier = __DIR__ . '/data/bungalows.sqlite';
if (!file_exists($fichier)) {
    exit("Base absente : ouvre d'abord la page d'accueil pour la créer.\n");
}

function connexion(string $fichier, int $busyMs = 5000): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA busy_timeout = ' . $busyMs);
    return $db;
}

function conflits(PDO $db, int $bungalow, string $arrivee, string $depart): int
{
    $st = $db->prepare(
        "SELECT
            (SELECT COUNT(*) FROM reservation
              WHERE id_bungalow = :b1 AND statut = 'CONFIRMEE'
                AND arrivee < :dep1 AND depart > :arr1)
          + (SELECT COUNT(*) FROM fermeture
              WHERE id_bungalow = :b2 AND debut < :dep2 AND fin > :arr2)"
    );
    $st->execute([
        ':b1' => $bungalow, ':dep1' => $depart, ':arr1' => $arrivee,
        ':b2' => $bungalow, ':dep2' => $depart, ':arr2' => $arrivee,
    ]);
    return (int) $st->fetchColumn();
}

function inserer(PDO $db): void
{
    $st = $db->prepare(
        "INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
             statut, net, taxe, verse, cree_le)
         VALUES (:b, 'Concurrence', :email, :arrivee, :depart, 2, 0,
                 'CONFIRMEE', 360000, 12000, 108000, '2026-12-18')"
    );
    $st->execute([
        ':b' => BUNGALOW, ':email' => EMAIL,
        ':arrivee' => ARRIVEE, ':depart' => DEPART,
    ]);
}

function compter(PDO $db): int
{
    $st = $db->prepare('SELECT COUNT(*) FROM reservation WHERE email = ?');
    $st->execute([EMAIL]);
    return (int) $st->fetchColumn();
}

function nettoyer(PDO $db): void
{
    $db->prepare('DELETE FROM reservation WHERE email = ?')->execute([EMAIL]);
}

echo "=== (a) Sans verrou : double réservation ===\n";
$c1 = connexion($fichier);
$c2 = connexion($fichier);
nettoyer($c1);

// Les deux clients vérifient avant que l'autre n'insère.
$libre1 = conflits($c1, BUNGALOW, ARRIVEE, DEPART) === 0;
$libre2 = conflits($c2, BUNGALOW, ARRIVEE, DEPART) === 0;
if ($libre1 && $libre2) {
    inserer($c1);
    inserer($c2);
}
echo 'Réservations enregistrées : ' . compter($c1) . " (le même bungalow est vendu deux fois)\n\n";

echo "=== (b) Avec BEGIN IMMEDIATE : la seconde demande est refusée ===\n";
nettoyer($c1);

$c1->exec('BEGIN IMMEDIATE');
if (conflits($c1, BUNGALOW, ARRIVEE, DEPART) === 0) {
    inserer($c1);
}

$c3 = connexion($fichier, 0);
try {
    $c3->exec('BEGIN IMMEDIATE');
    echo "Client 2 : verrou obtenu (ne devrait pas arriver)\n";
    $c3->exec('ROLLBACK');
} catch (PDOException $e) {
    echo "Client 2 : bloqué par la transaction de client 1\n";
}

$c1->exec('COMMIT');

$c3->exec('BEGIN IMMEDIATE');
if (conflits($c3, BUNGALOW, ARRIVEE, DEPART) > 0) {
    echo "Client 2 : bungalow occupé → ROLLBACK, aucune insertion\n";
    $c3->exec('ROLLBACK');
} else {
    inserer($c3);
    $c3->exec('COMMIT');
}
echo 'Réservations enregistrées : ' . compter($c1) . "\n\n";

nettoyer($c1);
echo "Nettoyage fait.\n";
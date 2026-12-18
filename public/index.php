<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Devis;
use Bungalows\Disponibilite;
use Bungalows\Tarification;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $requete = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = ?');
    $requete->execute([$saisie['id_bungalow']]);
    $bungalow = $requete->fetch();
    $arrivee = $saisie['arrivee'];
    $depart = $saisie['depart'];

    $erreurs = Validation::verifierDates($arrivee, $depart, $jour);
    if ($erreurs === []) {
        $erreurs = $bungalow === false
            ? ['Bungalow inconnu.']
            : Validation::verifierDemande($saisie, $jour, (int) $bungalow['capacite']);
    }

    $lignes = [];
    $detail = [];
    if ($erreurs === []) {
        $nombreNuits = Dates::ecartJours($arrivee, $depart);
        $minimum = Tarification::sejourMinimal($arrivee, $depart);
        if ($nombreNuits < $minimum) {
            $erreurs[] = "Ce séjour exige au moins $minimum nuits.";
        }
        if (!(new Disponibilite($db))->estLibre($saisie['id_bungalow'], $arrivee, $depart)) {
            $erreurs[] = 'Le bungalow est indisponible pour ces dates.';
        }
        if ($erreurs === []) {
            $devis = Devis::calculer($db, $saisie, $jour, (int) $bungalow['prix_base']);
            $detail = $devis['detail'];
            $lignes = Devis::lignes($devis);
        }
    }

    page([
        'saisie' => $saisie,
        'resultat' => ['erreurs' => $erreurs, 'lignes' => $lignes, 'detail' => $detail, 'reservable' => false],
        'message' => $erreurs === [] ? ['type' => 'ok', 'texte' => 'Demande acceptable.'] : null,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    try {
        $numero = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($numero === false) {
            throw new DomainException('Réservation inconnue.');
        }
        $montants = Annulation::enregistrer(Base::ouvrir(), $numero, jourDuFormulaire());
        $ar = static fn (int $montant): string => number_format($montant, 0, ',', ' ') . ' Ar';
        $message = ['type' => 'ok', 'texte' => sprintf(
            'Réservation annulée. Pénalité de %s. Remboursement de %s. Reste dû de %s.',
            $ar($montants['penalite']),
            $ar($montants['remboursement']),
            $ar($montants['reste_du'])
        )];
    } catch (DomainException $exception) {
        $message = ['type' => 'erreur', 'texte' => $exception->getMessage()];
    }

    page(['message' => $message]);
});

Flight::route('POST /reserver', function () {
    $jour = jourDuFormulaire();
    $demande = demande();
    $db = Base::ouvrir();

    // 1. Contrôles R1, R3, R4 puis R7 et disponibilité R2 et calcul du devis (R5 à R12).
    // 2. Si refus : page(['erreurs' => ..., 'saisie' => ...]).
    // 3. Sinon :
    $res = Reservation::enregistrer($db, $demande, $devis, $jour);
    page(['message' => ['type' => $res['ok'] ? 'ok' : 'erreur', 'texte' => $res['message']]]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation

Flight::start();

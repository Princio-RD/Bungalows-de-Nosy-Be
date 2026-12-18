<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Devis;
use Bungalows\Disponibilite;
use Bungalows\Reservation;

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
        'recherche' => null,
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

Flight::route('POST /disponibilite', function (): void {
    $data = Flight::request()->data;
    $recherche = [
        'id_bungalow' => (int) $data->id_bungalow,
        'nuits' => (string) $data->nuits,
        'debut' => (string) $data->debut,
    ];
    try {
        $nuits = filter_var($recherche['nuits'], FILTER_VALIDATE_INT);
        if ($nuits === false) {
            throw new DomainException('Le nombre de nuits doit être un entier.');
        }
        $arrivee = (new Disponibilite(Base::ouvrir()))->prochaineArrivee(
            $recherche['id_bungalow'], $nuits, $recherche['debut']
        );
        $recherche['resultat'] = $arrivee === null
            ? 'Aucune arrivée libre dans l’année.'
            : "Première arrivée libre le $arrivee.";
    } catch (DomainException $exception) {
        $recherche['erreur'] = $exception->getMessage();
    }

    page(['recherche' => $recherche]);
});

Flight::route('POST /devis', function (): void {
    $saisie = demande();
    $evaluation = Devis::preparer(Base::ouvrir(), $saisie, jourDuFormulaire());
    $devis = $evaluation['devis'];

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $evaluation['erreurs'],
            'lignes' => $devis === null ? [] : Devis::lignes($devis),
            'detail' => $devis['detail'] ?? [],
            'reservable' => $devis !== null,
        ],
        'message' => $devis !== null ? ['type' => 'ok', 'texte' => 'Demande acceptable.'] : null,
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

Flight::route('POST /reserver', function (): void {
    $saisie = demande();
    $reservation = Reservation::enregistrer(Base::ouvrir(), $saisie, jourDuFormulaire());
    page([
        'saisie' => $saisie,
        'message' => ['type' => $reservation['ok'] ? 'ok' : 'erreur', 'texte' => $reservation['message']],
    ]);
});

Flight::start();

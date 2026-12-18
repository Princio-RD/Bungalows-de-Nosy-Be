# Notes du binôme

- **A** — RAZAFINDRAZAKA Tiana Iavoniaina Nomenjanahary (ETU004384)
- **B** — RANDRIANASOLO Andrianaivo Princio (ETU004239)

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation des dates, de la capacité, de la durée et du nombre d’adultes (R1, R3, R4) | Disponibilité et chevauchements (R2) |
| 2 | Saisons, week-end et séjour minimal (R5 à R7) | Remises, taxe et acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation et contrôle de concurrence (R9, R15) |

## Architecture choisie

- `Base` ouvre la connexion PDO à SQLite et initialise la base de démonstration.
- `Dates` lit les dates, calcule les écarts et liste les nuits.
- `Validation` vérifie les dates en premier, puis cumule les refus de capacité, de durée et de nombre d’adultes.
- `Disponibilite` compte les conflits avec les réservations confirmées et les fermetures dans une seule requête paramétrée. L’option `ignorerId` permet d’exclure un séjour.
- `Tarification` détermine le coefficient de saison, le prix de chaque nuit et le séjour minimal.
- `Remise` compte les séjours terminés et choisit la meilleure remise applicable.
- `Taxe` calcule la taxe pour les adultes sur les sept premières nuits au maximum.
- `Acompte` calcule la somme à verser en ligne et applique l’arrondi au millier d’ariary supérieur.
- `Devis` rassemble le détail des nuits, la remise, le net, la taxe, le total et l’acompte.
- `Annulation` calcule les montants à partir du barème et enregistre le changement de statut.
- `POST /devis` valide la demande, contrôle la disponibilité et le séjour minimal, puis affiche le devis. `POST /annuler/@id` traite l’annulation et affiche son résultat.

Les niveaux 1 et 2 sont intégrés. Au niveau 3, `POST /reserver` vérifie la demande et recalcule le devis dans une transaction `BEGIN IMMEDIATE` avant d’enregistrer la réservation. Le parcours réserver, refuser le doublon, annuler, puis réserver à nouveau a été vérifié par requête HTTP. Le script `php concurrence.php` reproduit la double réservation sans verrou, puis teste le refus avec la méthode protégée, sur une base temporaire.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Arrivée et départ le 10/02/2027 | Refus, aucune nuit | Appel PHP à la validation |
| 2 | R1 | Arrivée le jour de la simulation et départ le lendemain | Accepté | Appel PHP à la validation |
| 3 | R3 | Vanille, 2 adultes et 5 enfants | Refus, 5 places nécessaires pour 4 | Appel PHP à la validation |
| 4 | R4 | Du 10/02 au 12/03/2027 avec 1 adulte | 30 nuits acceptées par la validation | Appel PHP à la validation |
| 5 | R4 | Du 10/02 au 13/03/2027 avec 0 adulte | Deux refus, 31 nuits et aucun adulte | Appel PHP à la validation |
| 6 | R2 | Vanille du 02/03 au 04/03/2027 | Indisponible pendant les travaux | Requête HTTP `POST /devis` |
| 7 | R2 | Vanille du 08/03 au 10/03/2027 | Accepté le jour de la réouverture | Appel PHP sur une base SQLite en mémoire chargée avec `seed.sql` |
| 8 | R2 | Ylang du 16/01 au 18/01/2027 | Accepté le jour du départ de la réservation précédente | Appel PHP sur une base SQLite en mémoire chargée avec `seed.sql` |
| 9 | R5, R7 | Vanille du 14/07 au 16/07/2027 | Refus, la nuit du 15/07 est en haute saison et impose 3 nuits | Requête HTTP `POST /devis` |
| 10 | R9, R10 | Cas C du TP, Vanille du 08/02 au 15/02/2027 pour Faly | La remise longue durée de 10 % l’emporte sur la fidélité de 8 % | Requête HTTP `POST /devis` |
| 11 | R11 | Cas F du TP, Baobab pendant 14 nuits avec 2 adultes | Taxe de 28 000 Ar sur les 7 premières nuits | Requête HTTP `POST /devis` |
| 12 | R12 | Cas A du TP, net de 612 000 Ar | Les 30 % du net (183 600 Ar) sont arrondis à 184 000 Ar | Requête HTTP `POST /devis` |
| 13 | R12 | Cas G du TP, simulation au 26/02/2027 et arrivée le 01/03/2027 | Acompte de 2 340 000 Ar, égal au net | Requête HTTP `POST /devis` |
| 14 | Bonus A | Vanille, 3 nuits à partir du 27/02/2027 | Première arrivée le 08/03/2027. Un séjour de trois nuits commencé le 27 février empiète sur la fermeture. | Requête HTTP `POST /disponibilite` |
| 15 | Bonus A | Fermeture de Baobab du 01/01/2027 au 01/01/2028, recherche d’une nuit à partir du 01/01/2027 | Aucune arrivée dans les 365 jours de recherche | Base SQLite en mémoire |
| 16 | Bonus B | Ylang, insertions confirmées du 10 au 13/04/2027 puis du 12 au 15/04/2027 | Première insertion acceptée, seconde refusée avec `CHEVAUCHEMENT` | Deux insertions SQL directes sur une base en mémoire |
| 17 | Bonus B | Ylang, arrivée le 13/04/2027 après une réservation qui part le même jour | Insertion acceptée | Insertion SQL directe sur une base en mémoire |

Les neuf devis chiffrés du TP (A à H, dont D2) et les trois cas de séjour minimal ont été vérifiés par requête HTTP. Les corrections de disponibilité ont ensuite été vérifiées sur une base SQLite neuve en mémoire. Une base locale déjà créée peut encore contenir les anciennes réservations de démonstration.

## Table de décision de l'annulation

| Pénalité sur le net | Jours avant l’arrivée hors haute saison | Jours avant l’arrivée en haute saison |
|---|---|---|
| 0 % | 14 jours ou plus | 28 jours ou plus |
| 30 % | 7 à 13 jours | 14 à 27 jours |
| 70 % | 2 à 6 jours | 4 à 13 jours |
| 100 % | 1 jour ou moins | 3 jours ou moins |

La saison dépend de la nuit d’arrivée. Une annulation à la date du départ ou après est refusée. Le remboursement correspond à `max(0, versé − pénalité)` et le reste dû à `max(0, pénalité − versé)`.

## Réponses aux questions

1. Deux périodes se chevauchent si `arrivee1 < depart2 && arrivee2 < depart1`. Dans l’ordre du tableau du TP, les réponses sont non, oui, oui et oui.
2. Le jour du départ est exclu des nuits réservées. Par exemple, un client quitte le bungalow le 14 janvier au matin et le suivant peut entrer le même jour après le ménage.
3. Dans C, la fidélité est applicable mais la remise de longue durée est plus forte. Dans E, la présence d’une nuit de haute saison écarte la fidélité avant toute comparaison.
4. La taxe de l’exemple F couvre les sept premières nuits pour deux adultes, soit `2 × 7 × 2 000 Ar = 28 000 Ar`.
5. Le 14 juillet relève de la saison moyenne et le 15 juillet de la haute saison. À 13 jours, on applique le palier normal de 7 à 13 jours (30 %) ou le palier de haute saison de 4 à 13 jours (70 %).
6. Un `DELETE` ferait perdre la date d’annulation et le montant remboursé. Le statut `ANNULEE` conserve ces informations et libère les nuits.
7. Sans transaction, A vérifie que le bungalow est libre → B vérifie et le trouve libre aussi → A insère → B insère. Avec `BEGIN IMMEDIATE`, A prend le verrou d’écriture avant de vérifier. Si B attend la fin de la transaction, sa vérification voit la réservation de A après le commit. Si B ne peut pas acquérir le verrou, sa demande ne peut pas insérer.

## Bogue le plus instructif

Le formulaire de demande affichait une 404 à l’envoi.
Il envoyait bien un POST vers `/devis`, mais Flight n’avait que la route `GET /`.
La déclaration `POST /devis` a relié le formulaire aux contrôles de validation et de disponibilité.
Le constructeur de `Disponibilite` a été adapté pour accepter la connexion PDO renvoyée par `Base`.
Deux requêtes HTTP ont confirmé la correction, avec un séjour accepté et un séjour indisponible.

## Bonus

- Sur la page d’accueil, le formulaire « Prochaine arrivée libre » demande le bungalow, le nombre de nuits et la date de début de recherche. Il examine dans l’ordre les 365 dates d’arrivée à partir de cette date. Il accepte des séjours de 1 à 30 nuits et tient compte des réservations confirmées et des fermetures. La dernière nuit du séjour peut se trouver au-delà de la fenêtre de recherche.
- Le script `bonus-declencheur.sql` s’applique à une base SQLite déjà initialisée. Il fournit deux exemples d’insertions directes et protège les insertions de réservations confirmées qui chevauchent une autre réservation confirmée du même bungalow.
- Le déclencheur protège l’intégrité des insertions même lorsque le programme appelant ne vérifie pas la disponibilité. La transaction `BEGIN IMMEDIATE` reste utile pour que la vérification, le recalcul du devis et l’insertion forment une seule opération, et pour gérer les conflits avant l’insertion. Le déclencheur complète cette protection.

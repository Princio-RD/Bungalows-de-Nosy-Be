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
- `Disponibilite` recherche un conflit avec une réservation confirmée ou une fermeture dans une requête paramétrée. L’option `ignorerId` permet d’exclure un séjour. La requête s’arrête au premier conflit, alors que le sujet demande un décompte.
- `POST /devis` appelle ces contrôles et renvoie le résultat à la page d’accueil.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Arrivée et départ le 10/02/2027 | Refus, aucune nuit | Appel PHP à la validation |
| 2 | R1 | Arrivée le jour de la simulation et départ le lendemain | Accepté | Appel PHP à la validation |
| 3 | R3 | Vanille, 2 adultes et 5 enfants | Refus, 5 places nécessaires pour 4 | Appel PHP à la validation |
| 4 | R4 | Du 10/02 au 12/03/2027 avec 1 adulte | 30 nuits acceptées par la validation | Appel PHP à la validation |
| 5 | R4 | Du 10/02 au 13/03/2027 avec 0 adulte | Deux refus, 31 nuits et aucun adulte | Appel PHP à la validation |
| 6 | R2 | Vanille du 02/03 au 04/03/2027 | Indisponible pendant les travaux | Requête HTTP `POST /devis` |
| 7 | R2 | Vanille du 08/03 au 10/03/2027 | Refus malgré la réouverture, une réservation de démonstration court jusqu’au 15/03 | Appel PHP sur une base SQLite en mémoire chargée avec `seed.sql` |
| 8 | R2 | Vanille du 15/03 au 17/03/2027 | Accepté le jour du départ de la réservation précédente | Requête HTTP `POST /devis` |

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

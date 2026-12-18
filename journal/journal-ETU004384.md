# Journal de bord individuel

**Nom et prénom :** RAZAFINDRAZAKA Tiana Iavoniaina Nomenjanahary
**Numéro étudiant :** ETU004384
**Binôme avec :** RANDRIANASOLO Andrianaivo Princio (ETU004239)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026 11h25 | 1 | Validation des dates du séjour (R1) | `a2cf6f2` | Vanille du 30/02 au 04/03/2027 est refusé pour date invalide. Du 10 au 10/02/2027, le départ est refusé. | Une date invalide entraîne un seul refus. |
| 2 | 18/12/2026 11h27 | 1 | Contrôle de la capacité du bungalow (R3) | `a738e39` | Du 10 au 13/02/2027, Ylang avec 2 adultes et 1 enfant est refusé. Vanille avec 2 adultes et 4 enfants est accepté, puis refusé avec 5 enfants. | Le cinquième enfant occupe une place supplémentaire, soit 5 places pour 4 disponibles. |
| 3 | 18/12/2026 11h30 | 1 | Contrôle de la durée et du nombre d’adultes (R4), regroupement des validations | `b22c5d4` | Vanille du 10/02 au 13/03/2027 est refusé pour 31 nuits. Du 10 au 13/02, une demande sans adulte est refusée. | Pour 31 nuits sans adulte, la méthode renvoie les deux refus ensemble. |
| 4 | 18/12/2026 12h50 | 2 | Calcul du coefficient de saison par nuit (R5) | `11649eb` | Vanille du 13 au 18/07/2027 passe en haute saison le 15/07. Sous-total de 1 350 000 Ar. | Les nuits du 31/12 et du 01/01 restent en haute saison. |
| 5 | 18/12/2026 13h06 | 2 | Majoration des nuits du vendredi et du samedi (R6) | `00999ab` |  Vanille du 04 au 07/02/2027 coûte 180 000 Ar le jeudi et 216 000 Ar par nuit le vendredi et le samedi. Sous-total de 612 000 Ar. | Les coefficients de saison et de week-end se multiplient. |
| 6 | 18/12/2026 13h15 | 2 | Calcul de la durée minimale du séjour (R7) | `7e6547c` |  Vanille du 24 au 27/12/2027, refus (5 nuits minimum). Du 14 au 16/07, refus (3 nuits minimum). Du 20 au 23/12, séjour accepté. | Le minimum dépend de toutes les nuits du séjour. |
| 7 | 18/12/2026 13h22 | 2 | Intégration de R5 à R7 dans le devis | `73959b6` | Requêtes HTTP sur `POST /devis`. Vanille du 20 au 23 décembre affiche 3 nuits et 810 000 Ar. Du 24 au 27 décembre, le formulaire affiche le minimum de 5 nuits. | Le devis affiche le détail des nuits et le sous-total. |
| 8 | 18/12/2026 13h34 | 3 | Calcul de la pénalité, du remboursement et du reste dû (R13) | `29b0aa6` |  Rakoto, Ylang du 10 au 14/01/2027. Annulation le 27/12/2026, remboursement de 137 000 Ar. Le 03/01, pénalité de 136 800 Ar et remboursement de 200 Ar. Le 05/01, reste dû de 182 200 Ar. | Barème hors haute saison. |
| 9 | 18/12/2026 13h46 | 3 | Barème d’annulation en haute saison (R14) | `c60c907` | Vanille du 10 au 15/08/2027. Annulations les 13/07, 28/07, 06/08 et 07/08. Pénalités respectives de 0 Ar, 1 020 600 Ar, 1 020 600 Ar et 1 458 000 Ar. | Les seuils sont doublés selon la saison de la nuit d’arrivée. |
| 10 | 18/12/2026 14h06 | 3 | Intégration de l’annulation au formulaire | `373ba33` |  Une seconde annulation ou une annulation à la date du départ est refusée. Après annulation de Rakoto, Ylang du 10 au 14/01/2027 redevient disponible. | Le remboursement, la pénalité et la date sont enregistrés en base. |
| 11 | 18/12/2026 16h03 | Bonus | Recherche d’une arrivée libre et déclencheur anti-chevauchement | `f384a78` | Vanille, 3 nuits à partir du 27/02/2027, première arrivée le 08/03. Deux insertions directes sur Ylang, seconde refusée avec `CHEVAUCHEMENT`. | Vérifications HTTP et SQLite sur des bases isolées. |

### Vérification du niveau 2 avant fusion

Cinq essais ont été rejoués par requête HTTP sur `POST /devis` pour Vanille, avec deux adultes, aucun enfant et le 18/12/2026 comme date de simulation.

| Séjour en 2027 | Résultat observé |
|---|---|
| 14 au 17 juillet | Sous-total de 810 000 Ar |
| 11 au 15 février | Sous-total de 792 000 Ar |
| 14 au 16 juillet | Refus, 3 nuits minimum |
| 24 au 27 décembre | Refus, 5 nuits minimum |
| 20 au 23 décembre | Sous-total de 810 000 Ar |

### Vérification des niveaux 1 à 3 sur `dev`

Les essais HTTP ont été rejoués sur une copie isolée, avec des données neuves pour chaque annulation chiffrée.

| Niveau | Résultat sur `4498f75` |
|---|---|
| 1 | 15 cas du TP sur 15. Vanille est disponible à la réouverture le 08/03/2027. |
| 2 | 9 devis chiffrés sur 9 et 3 cas de séjour minimal sur 3. |
| 3 — Annulation | 7 cas chiffrés sur 7. Cinq contrôles supplémentaires confirment les refus et la remise en disponibilité après annulation. |
| 3 — Réservation et concurrence | Sur `4498f75`, la route renvoyait une erreur 500 et le script ne démarrait pas. Après la correction `7154bb6`, le parcours complet a réussi. La première réservation aboutit, la seconde est refusée, puis l’annulation permet de réserver à nouveau. Le script de concurrence montre deux réservations sans verrou et une seule avec le verrou. |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `3a751fe`| correction sur l'importation du pdo | `c78332c` |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `c2ea369` |
| 2 | `niveau-2` | `d5a4bb0` |
| 3 | `niveau-3` |`7154bb6` |

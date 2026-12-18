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
| 1 | 18/12/2026 11h25 | 1 | Validation des dates du séjour (R1) | `a2cf6f2` | Avec le 18/12/2026 comme date du jour, arrivée le 18 et départ le 19 acceptés. Le 30/02/2027 est refusé. | Une date invalide entraîne un seul refus. |
| 2 | 18/12/2026 11h27 | 1 | Contrôle de la capacité du bungalow (R3) | `a738e39` | Vanille, 2 adultes et 4 enfants acceptés. Avec 5 enfants, la demande est refusée. | Le cinquième enfant occupe une place supplémentaire, soit 5 places pour 4 disponibles. |
| 3 | 18/12/2026 11h30 | 1 | Contrôle de la durée et du nombre d’adultes (R4), regroupement des validations | `b22c5d4` | Avec 1 adulte, du 10/02 au 12/03/2027, 30 nuits acceptées. Jusqu’au 13/03, 31 nuits refusées. | Pour 31 nuits sans adulte, la méthode renvoie les deux refus ensemble. |
| 4 | 18/12/2026 12h50 | 2 | Calcul du coefficient de saison par nuit (R5) | `11649eb` | 15 tests PHP. Le 14/07 vaut 120 % et le 15/07 vaut 150 %. | Les nuits du 31/12 et du 01/01 restent en haute saison. |
| 5 | 18/12/2026 13h06 | 2 | Majoration des nuits du vendredi et du samedi (R6) | `00999ab` | 7 tests PHP. Le vendredi 16/07/2027, une nuit à 120 000 Ar de base coûte 216 000 Ar. | Les coefficients de saison et de week-end se multiplient. |
| 6 | 18/12/2026 13h15 | 2 | Calcul de la durée minimale du séjour (R7) | `7e6547c` | 9 tests PHP. Du 24 au 27 décembre, les 3 nuits sont insuffisantes car le minimum est de 5. | Le minimum dépend de toutes les nuits du séjour. |
| 7 | 18/12/2026 13h22 | 2 | Intégration de R5 à R7 dans le devis | `73959b6` | Requêtes HTTP sur `POST /devis`. Vanille du 20 au 23 décembre affiche 3 nuits et 810 000 Ar. Du 24 au 27 décembre, le formulaire affiche le minimum de 5 nuits. | Le devis affiche le détail des nuits et le sous-total. |
| 8 | 18/12/2026 13h34 | 3 | Calcul de la pénalité, du remboursement et du reste dû (R13) | `29b0aa6` | 10 tests PHP. Pour Rakoto, une annulation 7 jours avant l’arrivée donne 136 800 Ar de pénalité et 200 Ar de remboursement. | Barème hors haute saison. R14 reste à ajouter. |
| 9 | 18/12/2026 13h46 | 3 | Barème d’annulation en haute saison (R14) | `c60c907` | 9 essais PHP. Pour une arrivée le 10/08/2027, une annulation 4 jours avant donne une pénalité de 70 %, contre 100 % à 3 jours. | Les seuils sont doublés selon la saison de la nuit d’arrivée. |
| 10 | 18/12/2026 14h06 | 3 | Intégration de l’annulation au formulaire | `373ba33` | 7 cas sur SQLite en mémoire, dont le passage à `ANNULEE` et la libération des nuits. Requête HTTP avec un identifiant inconnu. | Le remboursement, la pénalité et la date sont enregistrés en base. |

### Vérification du niveau 2 avant fusion

Cinq essais ont été rejoués par requête HTTP sur `POST /devis` pour Vanille, avec deux adultes, aucun enfant et le 18/12/2026 comme date de simulation.

| Séjour en 2027 | Résultat observé |
|---|---|
| 14 au 17 juillet | Sous-total de 810 000 Ar |
| 11 au 15 février | Sous-total de 792 000 Ar |
| 14 au 16 juillet | Refus, 3 nuits minimum |
| 24 au 27 décembre | Refus, 5 nuits minimum |
| 20 au 23 décembre | Sous-total de 810 000 Ar |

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
| 1 | `niveau-1` | `a37771c`|
| 2 | `niveau-2` | `d5a4bb0` |
| 3 | `niveau-3` | |
